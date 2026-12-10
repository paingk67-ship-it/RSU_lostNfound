@extends('layouts.app')
@section('title', 'RIC Lost & Found')

@section('hero')
<section class="hero">
    <div class="container" style="padding-top:0;padding-bottom:0">
        <h1>Welcome to RIC Lost and Found</h1>
        <p>Report and search belongings lost or found on campus.</p>
        <form method="GET" action="{{ route('items.index') }}">
            <input name="q" placeholder='Search items, e.g. "backpack"'>
            <button class="btn" style="background:#fff;color:#0d6efd" type="submit">Search</button>
        </form>
        @guest
            <a class="btn btn-sm" style="background:#fff;color:#0d6efd" href="{{ route('login') }}">Login</a>
            <a class="btn btn-sm btn-outline" href="{{ route('register') }}">Register</a>
        @endguest
    </div>
</section>
@endsection

@section('content')
    <h2>Recent Lost and Found Items</h2>
    <div class="grid">
        @forelse ($items as $item)
            @include('items._card', ['item' => $item])
        @empty
            <p>No items reported yet.</p>
        @endforelse
    </div>
@endsection
