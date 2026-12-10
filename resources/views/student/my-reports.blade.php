@extends('layouts.app')
@section('title', 'My Reports')

@section('content')
    <h2>My Reports</h2>
    <div class="card">
        <table>
            <thead>
                <tr><th>Item Name</th><th>Type</th><th>Date Submitted</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                    <td><span class="badge {{ $item->type }}">{{ ucfirst($item->type) }}</span></td>
                    <td>{{ $item->created_at->format('d M Y') }}</td>
                    <td><span class="badge {{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4">You have not submitted any reports yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
