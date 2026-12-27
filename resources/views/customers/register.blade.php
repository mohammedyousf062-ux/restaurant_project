@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="card narrow">
        <h1>Create customer account</h1>
        <form method="POST" action="{{ route('customers.register.store') }}">
            @csrf
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required maxlength="255">
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255">
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required minlength="8">
            @error('password')<div class="field-error">{{ $message }}</div>@enderror
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8">
            <p><button>Create account</button></p>
        </form>
        <p>Already registered? <a href="{{ route('customers.login') }}">Log in</a></p>
    </div>
@endsection
