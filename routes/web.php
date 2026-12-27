<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeAuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuItemController::class, 'home'])->name('home');

Route::get('/menuitems', [MenuItemController::class, 'index'])->name('menuitems.index');
Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');

Route::middleware('guest:employee')->group(function () {
    Route::get('/employee/login', [EmployeeAuthController::class, 'create'])->name('employee.login');
    Route::post('/employee/login', [EmployeeAuthController::class, 'store'])
        ->middleware('throttle:5,1')->name('employee.login.store');
});

Route::middleware('guest:customer')->group(function () {
    Route::get('/customers/register', [CustomerController::class, 'create'])->name('customers.register');
    Route::post('/customers/register', [CustomerController::class, 'store'])->name('customers.register.store');
    Route::get('/customers/login', [CustomerController::class, 'login'])->name('customers.login');
    Route::post('/customers/login', [CustomerController::class, 'authenticate'])
        ->middleware('throttle:5,1')->name('customers.login.store');
});

Route::middleware('auth:employee')->group(function () {
    Route::post('/employee/logout', [EmployeeAuthController::class, 'destroy'])->name('employee.logout');

    Route::get('/menuitems/create', [MenuItemController::class, 'create'])->name('menuitems.create');
    Route::post('/menuitems', [MenuItemController::class, 'store'])->name('menuitems.store');
    Route::get('/menuitems/edit/{menuItem}', [MenuItemController::class, 'edit'])->name('menuitems.edit');
    Route::put('/menuitems/{menuItem}', [MenuItemController::class, 'update'])->name('menuitems.update');
    Route::delete('/menuitems/{menuItem}', [MenuItemController::class, 'destroy'])->name('menuitems.destroy');

    Route::get('/sections/create', [SectionController::class, 'create'])->name('sections.create');
    Route::post('/sections', [SectionController::class, 'store'])->name('sections.store');
    Route::get('/sections/{section}/edit', [SectionController::class, 'edit'])->name('sections.edit');
    Route::put('/sections/{section}', [SectionController::class, 'update'])->name('sections.update');
    Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy');

    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

    Route::get('/orders', [OrderController::class, 'employeeIndex'])->name('orders.employee.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

Route::middleware('auth:customer')->group(function () {
    Route::get('/customers/me', [CustomerController::class, 'show'])->name('customers.me');
    Route::post('/customers/logout', [CustomerController::class, 'logout'])->name('customers.logout');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{menuItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{menuItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class, 'customerIndex'])->name('orders.customer.index');
});

Route::get('/menuitems/{menuItem}', [MenuItemController::class, 'show'])->name('menuitems.show');
Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sections.show');
