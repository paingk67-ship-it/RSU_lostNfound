@extends('layouts.app')
@section('title', 'Item Management')

@section('content')
    <h2>Item Management</h2>

    <div class="card">
        <form class="search-bar" method="GET" action="{{ route('admin.items') }}">
            <input name="q" value="{{ request('q') }}" placeholder="Search reported items">
            <button class="btn" type="submit" style="min-width:140px">Search</button>
        </form>

        <table>
            <thead>
                <tr><th>ID</th><th>Item</th><th>Type</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td><span class="badge {{ $item->type }}">{{ ucfirst($item->type) }}</span></td>
                    <td><span class="badge {{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline btn-sm" href="{{ route('admin.items.show', $item) }}">View</a>
                            <a class="btn btn-outline btn-sm" href="{{ route('admin.items.edit', $item) }}">Edit</a>

                            <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
                                  onsubmit="return confirm('Delete this report?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-red btn-sm" type="submit">Delete</button>
                            </form>

                            <form method="POST" action="{{ route('admin.items.status', $item) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-green btn-sm" type="submit">Update Status</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No items found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
