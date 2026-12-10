@extends('layouts.app')
@section('title', 'Student Dashboard')

@section('content')
    <h2>Welcome back, {{ \Illuminate\Support\Str::before($user->name, ' ') }}</h2>

    <div class="grid-3">
        <div class="card stat"><small>My Reports</small><strong>{{ $stats['total'] }}</strong></div>
        <div class="card stat"><small>Open Reports</small><strong>{{ $stats['open'] }}</strong></div>
        <div class="card stat"><small>Resolved Reports</small><strong>{{ $stats['resolved'] }}</strong></div>
    </div>

    <div class="card" style="margin-top:16px">
        <strong>Quick Actions</strong>
        <p class="actions">
            <a class="btn" href="{{ route('items.create', ['type' => 'lost']) }}">Report Lost Item</a>
            <a class="btn btn-green" href="{{ route('items.create', ['type' => 'found']) }}">Report Found Item</a>
            <a class="btn btn-outline" href="{{ route('my-reports') }}">View My Reports</a>
        </p>
    </div>
@endsection
