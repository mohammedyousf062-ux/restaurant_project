@extends('layouts.app')

@section('title', 'Add employee')

@section('content')
    <div class="card narrow">
        <h1>Add employee</h1>
        @include('employees._form', ['employee' => null])
    </div>
@endsection
