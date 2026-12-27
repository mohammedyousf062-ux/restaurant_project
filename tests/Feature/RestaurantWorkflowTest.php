<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirects_use_the_matching_login(): void
    {
        $this->get('/employees')->assertRedirect(route('employee.login'));
        $this->get('/menuitems/create')->assertRedirect(route('employee.login'));
        $this->get('/sections/create')->assertRedirect(route('employee.login'));
        $this->get('/cart')->assertRedirect(route('customers.login'));
    }

    public function test_menu_is_public_but_staff_changes_require_an_employee_session(): void
    {
        [$section, $item] = $this->makeMenuItem();

        $this->get(route('menuitems.index'))->assertOk()->assertSee($item->name);
        $this->get(route('menuitems.show', $item))->assertOk()->assertSee($section->name);
        $this->post(route('menuitems.store'), [
            'name' => 'Unauthorized item',
            'section_id' => $section->id,
            'price' => '4.00',
        ])->assertRedirect(route('employee.login'));
        $this->assertDatabaseMissing('menu_items', ['name' => 'Unauthorized item']);
    }

    public function test_only_admin_employees_can_manage_employees(): void
    {
        $operator = Employee::create([
            'name' => 'Operator',
            'role' => 'operation',
            'email' => 'operator@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($operator, 'employee')
            ->get(route('employees.index'))
            ->assertForbidden();
    }

    public function test_sections_with_menu_items_cannot_be_deleted(): void
    {
        [$section] = $this->makeMenuItem();
        $admin = $this->makeAdmin();

        $this->actingAs($admin, 'employee')
            ->delete(route('sections.destroy', $section))
            ->assertRedirect(route('sections.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('sections', ['id' => $section->id]);
    }

    public function test_customer_can_order_cart_items_and_only_sees_their_own_orders(): void
    {
        [, $item] = $this->makeMenuItem(price: '5.25');
        $customer = Customer::create([
            'name' => 'First customer',
            'email' => 'first@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($customer, 'customer');
        $this->post(route('cart.store'), ['item_id' => $item->id, 'qty' => 2])->assertRedirect(route('cart.index'));
        $this->post(route('cart.store'), ['item_id' => $item->id, 'qty' => 1])->assertRedirect(route('cart.index'));
        $this->get(route('cart.index'))->assertOk()->assertSee('15.75');
        $this->post(route('orders.store'))->assertRedirect(route('orders.customer.index'));

        $order = Order::with('items')->sole();
        $this->assertSame('15.75', $order->total);
        $this->assertSame('5.25', $order->items->sole()->price);
        $this->assertSame(3, $order->items->sole()->quantity);
        $this->assertDatabaseMissing('cartsitems', ['customer_id' => $customer->id, 'item_id' => $item->id]);

        $otherCustomer = Customer::create([
            'name' => 'Second customer',
            'email' => 'second@example.test',
            'password' => 'password',
        ]);
        $this->actingAs($otherCustomer, 'customer')
            ->get(route('orders.customer.index'))
            ->assertOk()
            ->assertDontSee('First customer')
            ->assertDontSee('15.75');
    }

    public function test_empty_carts_cannot_be_ordered_and_employee_can_update_status(): void
    {
        $customer = Customer::create([
            'name' => 'Customer',
            'email' => 'customer@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($customer, 'customer')
            ->post(route('orders.store'))
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $order = $customer->orders()->create(['status' => 'pending', 'total' => '0.00']);
        $employee = $this->makeAdmin();

        $this->actingAs($employee, 'employee')
            ->patch(route('orders.status', $order), ['status' => 'preparing'])
            ->assertRedirect(route('orders.employee.index'));

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'preparing']);
    }

    public function test_employee_login_is_throttled_after_five_attempts(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('employee.login.store'), [
                'email' => 'missing@example.test',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post(route('employee.login.store'), [
            'email' => 'missing@example.test',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    /**
     * @return array{Section, MenuItem}
     */
    private function makeMenuItem(string $price = '5.00'): array
    {
        $section = Section::create(['name' => 'Test section']);
        $item = MenuItem::create([
            'name' => 'Test dish',
            'section_id' => $section->id,
            'description' => 'A test dish',
            'price' => $price,
        ]);

        return [$section, $item];
    }

    private function makeAdmin(): Employee
    {
        return Employee::create([
            'name' => 'Admin',
            'role' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
    }
}
