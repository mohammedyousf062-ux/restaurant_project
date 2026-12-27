@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <div class="actions">
        <h1>Menu items</h1>
        @auth('employee')<a class="button" href="{{ route('menuitems.create') }}">Add menu item</a>@endauth
    </div>
    @if ($menuItems->isEmpty())
        <p>No menu items yet.</p>
    @else
        <table>
            <thead><tr><th>Name</th><th>Section</th><th>Description</th><th>Price</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach ($menuItems as $menuItem)
                <tr>
                    <td><a href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
                    <td>{{ $menuItem->section->name }}</td>
                    <td>{{ $menuItem->description }}</td>
                    <td>${{ number_format((float) $menuItem->price, 2) }}</td>
                    <td class="actions">
                        @auth('employee')
                            <a href="{{ route('menuitems.edit', $menuItem) }}">Edit</a>
                            <form method="POST" action="{{ route('menuitems.destroy', $menuItem) }}" onsubmit="return confirm('Delete this menu item?')">
                                @csrf @method('DELETE')<button class="danger">Delete</button>
                            </form>
                        @endauth
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
