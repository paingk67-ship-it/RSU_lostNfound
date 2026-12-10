@extends('layouts.app')
@section('title', 'Submit Item Report')

@section('content')
    <h2>Submit Item Report</h2>
    <div class="card">
        <form method="POST" action="{{ route('items.store') }}">
            @csrf
            @php($item = request('type') === 'found' ? new \App\Models\Item(['type' => 'found']) : null)
            @include('items._fields')
            <p><button class="btn" type="submit">Submit Report</button></p>
        </form>
    </div>
@endsection
