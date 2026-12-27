@extends('layouts.app')

@section('title', 'Customer login')

@section('content')
    <div class="card narrow">
        <h1>Customer login</h1>
        <form method="POST" action="{{ route('customers.login.store') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            <p><button>Log in</button></p>
        </form>
        <p>Need an account? <a href="{{ route('customers.register') }}">Register</a></p>
    </div>
@endsection
