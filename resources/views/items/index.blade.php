@extends('layouts.app')
@section('title', 'Lost and Found Listings')

@section('content')
    <h2>Lost and Found Listings</h2>

    <form class="card search-bar" method="GET" action="{{ route('items.index') }}">
        <input name="q" value="{{ request('q') }}" placeholder="Search by keyword" style="flex:2">
        <select name="type" style="flex:1">
            <option value="">Lost / Found</option>
            <option value="lost" @selected(request('type') === 'lost')>Lost</option>
            <option value="found" @selected(request('type') === 'found')>Found</option>
        </select>
        <select name="category" style="flex:1">
            <option value="">All Categories</option>
            @foreach (\App\Models\Item::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Search</button>
    </form>

    <div class="grid">
        @forelse ($items as $item)
            @include('items._card', ['item' => $item])
        @empty
            <p>No items found.</p>
        @endforelse
    </div>
@endsection
