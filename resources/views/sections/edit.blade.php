@extends('layouts.app')

@section('title', 'Edit section')

@section('content')
    <div class="card narrow">
        <h1>Edit {{ $section->name }}</h1>
        @include('sections._form')
    </div>
@endsection
