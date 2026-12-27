@extends('layouts.app')

@section('title', 'Edit employee')

@section('content')
    <div class="card narrow">
        <h1>Edit {{ $employee->name }}</h1>
        @include('employees._form')
    </div>
@endsection
