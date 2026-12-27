<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.index', ['employees' => Employee::orderBy('name')->get()]);
    }

    public function create(): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        Employee::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'operation'])],
            'email' => ['required', 'email', 'max:255', 'unique:employees,email'],
            'password' => ['required', 'string', 'min:8'],
        ]));

        return redirect()->route('employees.index')->with('success', 'Employee created.');
    }

    public function show(Employee $employee): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.show', ['employee' => $employee]);
    }

    public function edit(Employee $employee): View
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        return view('employees.edit', ['employee' => $employee]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'operation'])],
            'email' => ['required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employee->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Employee updated.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        abort_unless(Auth::guard('employee')->user()->role === 'admin', 403);

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted.');
    }
}
