@extends('layouts.app')

@section('title', 'Add section')

@section('content')
    <div class="card narrow">
        <h1>Add section</h1>
        @include('sections._form', ['section' => null])
    </div>
@endsection
