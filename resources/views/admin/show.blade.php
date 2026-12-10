@extends('layouts.app')
@section('title', 'Report Review')

@section('content')
    <h2>Report Review</h2>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px">
        <div class="card">
            <strong>Item Information</strong>
            <table class="detail">
                <tr><th>Item</th><td>{{ $item->name }}</td></tr>
                <tr><th>Type</th><td>{{ ucfirst($item->type) }}</td></tr>
                <tr><th>Category</th><td>{{ $item->category }}</td></tr>
                <tr><th>Description</th><td>{{ $item->description }}</td></tr>
                <tr><th>Location</th><td>{{ $item->location }}</td></tr>
                <tr><th>Date</th><td>{{ $item->date->format('d M Y') }}</td></tr>
            </table>
        </div>

        <div class="card">
            <strong>Student Contact</strong>
            <p>
                {{ $item->user->name }}<br>
                {{ $item->contact }}
            </p>
            <strong>Current Status</strong>
            <p><span class="badge {{ $item->status }}">{{ ucfirst($item->status) }}</span></p>
        </div>
    </div>

    <div class="actions" style="margin-top:16px">
        <form method="POST" action="{{ route('admin.items.status', $item) }}">
            @csrf @method('PATCH')
            <button class="btn btn-green" type="submit">
                {{ $item->status === 'open' ? 'Mark as Resolved' : 'Re-open' }}
            </button>
        </form>
        <a class="btn btn-outline" href="{{ route('admin.items.edit', $item) }}">Edit</a>
        <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Delete this report?')">
            @csrf @method('DELETE')
            <button class="btn btn-red" type="submit">Delete</button>
        </form>
        <a class="btn btn-outline" href="{{ route('admin.items') }}">Back</a>
    </div>
@endsection
