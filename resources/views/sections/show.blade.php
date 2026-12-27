@extends('layouts.app')

@section('title', $section->name)

@section('content')
    <p><a href="{{ route('sections.index') }}">← Sections</a></p>
    <h1>{{ $section->name }}</h1>
    @auth('employee')<p><a class="button" href="{{ route('sections.edit', $section) }}">Edit section</a></p>@endauth
    @if ($section->menuItems->isEmpty())
        <p>No menu items in this section yet.</p>
    @else
        <table>
            <thead><tr><th>Name</th><th>Description</th><th>Price</th></tr></thead>
            <tbody>
            @foreach ($section->menuItems as $menuItem)
                <tr>
                    <td><a href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
                    <td>{{ $menuItem->description }}</td>
                    <td>${{ number_format((float) $menuItem->price, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
