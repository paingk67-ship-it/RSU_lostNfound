@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
    <h2>Admin Dashboard</h2>

    <div class="grid-3">
        <div class="card stat"><small>Total Reported Items</small><strong>{{ $stats['total'] }}</strong></div>
        <div class="card stat"><small>Open Reports</small><strong>{{ $stats['open'] }}</strong></div>
        <div class="card stat"><small>Resolved Reports</small><strong>{{ $stats['resolved'] }}</strong></div>
    </div>

    <div class="card" style="margin-top:16px">
        <strong>Navigation</strong>
        <p><a class="btn" href="{{ route('admin.items') }}">Manage Items</a></p>
    </div>
@endsection
