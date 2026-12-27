@extends('layouts.app')

@section('title', 'Edit menu item')

@section('content')
    <div class="card narrow">
        <h1>Edit {{ $menuItem->name }}</h1>
        @include('menuitems._form')
    </div>
@endsection
