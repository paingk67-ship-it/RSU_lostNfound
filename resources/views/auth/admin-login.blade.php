@extends('layouts.app')
@section('title', 'Administrator Login')

@section('content')
<div class="card form-box">
    <h2>Administrator Login</h2>
    <form method="POST" action="{{ route('admin.login.attempt') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <p><button class="btn btn-block" type="submit">Login</button></p>
    </form>
</div>
@endsection
