@extends('layouts.app')

@section('title', $employee->name)

@section('content')
    <div class="card narrow">
        <h1>{{ $employee->name }}</h1>
        <p>Role: {{ ucfirst($employee->role) }}</p>
        <p>Email: {{ $employee->email }}</p>
        <p><a class="button" href="{{ route('employees.edit', $employee) }}">Edit employee</a></p>
    </div>
@endsection
