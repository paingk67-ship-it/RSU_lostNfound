@extends('layouts.app')
@section('title', 'Edit Item')

@section('content')
    <h2>Edit Item #{{ $item->id }}</h2>
    <div class="card">
        <form method="POST" action="{{ route('admin.items.update', $item) }}">
            @csrf @method('PUT')
            @include('items._fields')

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="open" @selected(old('status', $item->status) === 'open')>Open</option>
                <option value="resolved" @selected(old('status', $item->status) === 'resolved')>Resolved</option>
            </select>

            <p class="actions">
                <button class="btn" type="submit">Save Changes</button>
                <a class="btn btn-outline" href="{{ route('admin.items') }}">Cancel</a>
            </p>
        </form>
    </div>
@endsection
