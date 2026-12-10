@extends('layouts.app')
@section('title', 'Item Details')

@section('content')
    <h2>Item Details</h2>
    <div class="card">
        <span class="badge {{ $item->type }}">{{ ucfirst($item->type) }}</span>
        <span class="badge {{ $item->status }}">{{ ucfirst($item->status) }}</span>
        <h3>{{ $item->name }}</h3>

        <table class="detail">
            <tr><th>Item Type</th><td>{{ ucfirst($item->type) }}</td></tr>
            <tr><th>Category</th><td>{{ $item->category }}</td></tr>
            <tr><th>Description</th><td>{{ $item->description }}</td></tr>
            <tr><th>Location</th><td>{{ $item->location }}</td></tr>
            <tr><th>Date</th><td>{{ $item->date->format('d M Y') }}</td></tr>
            <tr><th>Contact Information</th><td>{{ $item->contact }}</td></tr>
        </table>

        <p><a class="btn btn-outline btn-sm" href="{{ route('items.index') }}">Back to Listings</a></p>
    </div>
@endsection
