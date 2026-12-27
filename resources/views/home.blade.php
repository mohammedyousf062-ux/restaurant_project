@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Welcome to our restaurant</h1>
    <p class="muted">Browse our menu and order your favourites.</p>
    @forelse ($sections as $section)
        <section class="card">
            <h2><a href="{{ route('sections.show', $section) }}">{{ $section->name }}</a></h2>
            <div class="grid">
                @forelse ($section->menuItems as $item)
                    <article>
                        <h3><a href="{{ route('menuitems.show', $item) }}">{{ $item->name }}</a></h3>
                        <p>{{ $item->description }}</p>
                        <p class="price">${{ number_format((float) $item->price, 2) }}</p>
                    </article>
                @empty
                    <p class="muted">No menu items in this section yet.</p>
                @endforelse
            </div>
        </section>
    @empty
        <p>No menu sections are available yet.</p>
    @endforelse
@endsection
