@extends('layouts.app')

@section('title', 'Staff login')

@section('content')
    <div class="card narrow">
        <h1>Employee login</h1>
        <form method="POST" action="{{ route('employee.login.store') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            <p><button>Log in</button></p>
        </form>
    </div>
@endsection
