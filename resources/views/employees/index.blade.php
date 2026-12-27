@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="actions"><h1>Employees</h1><a class="button" href="{{ route('employees.create') }}">Add employee</a></div>
    <table>
        <thead><tr><th>Name</th><th>Role</th><th>Email</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach ($employees as $employee)
            <tr>
                <td><a href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></td>
                <td>{{ ucfirst($employee->role) }}</td>
                <td>{{ $employee->email }}</td>
                <td class="actions">
                    <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                    <form method="POST" action="{{ route('employees.destroy', $employee) }}" onsubmit="return confirm('Delete this employee?')">
                        @csrf @method('DELETE')<button class="danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
