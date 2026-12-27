<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Employee::firstOrCreate(
            ['email' => 'admin@restaurant.test'],
            ['name' => 'Restaurant Admin', 'role' => 'admin', 'password' => 'password'],
        );

        $mains = Section::firstOrCreate(['name' => 'Main courses']);
        $drinks = Section::firstOrCreate(['name' => 'Drinks']);
        $desserts = Section::firstOrCreate(['name' => 'Desserts']);

        foreach ([
            [$mains, 'Classic burger', 'Grilled beef, lettuce, tomato and house sauce.', 12.50],
            [$mains, 'Margherita pizza', 'Tomato, mozzarella and fresh basil.', 14.00],
            [$drinks, 'Fresh lemonade', 'House-made lemon and mint lemonade.', 4.00],
            [$drinks, 'Espresso', 'A double shot of house-roasted coffee.', 3.00],
            [$desserts, 'Chocolate cake', 'Rich chocolate cake with ganache.', 6.50],
        ] as [$section, $name, $description, $price]) {
            MenuItem::firstOrCreate(
                ['name' => $name],
                [
                    'section_id' => $section->id,
                    'description' => $description,
                    'price' => $price,
                ],
            );
        }
    }
}
