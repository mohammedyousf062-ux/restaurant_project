@extends('layouts.app')

@section('title', 'Sections')

@section('content')
    <div class="actions">
        <h1>Menu sections</h1>
        @auth('employee')<a class="button" href="{{ route('sections.create') }}">Add section</a>@endauth
    </div>
    @if ($sections->isEmpty())
        <p>No sections yet.</p>
    @else
        <table>
            <thead><tr><th>Name</th><th>Menu items</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach ($sections as $section)
                <tr>
                    <td><a href="{{ route('sections.show', $section) }}">{{ $section->name }}</a></td>
                    <td>{{ $section->menu_items_count }}</td>
                    <td class="actions">
                        @auth('employee')
                            <a href="{{ route('sections.edit', $section) }}">Edit</a>
                            <form method="POST" action="{{ route('sections.destroy', $section) }}" onsubmit="return confirm('Delete this section?')">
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
