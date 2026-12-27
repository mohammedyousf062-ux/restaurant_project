@extends('layouts.app')

@section('title', 'Add menu item')

@section('content')
    <div class="card narrow">
        <h1>Add menu item</h1>
        @include('menuitems._form')
    </div>
@endsection
