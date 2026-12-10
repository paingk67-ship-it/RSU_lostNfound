@extends('layouts.app')
@section('title', 'Student Login')

@section('content')
<div class="card form-box">
    <h2>Student Login</h2>
    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <p><button class="btn btn-block" type="submit">Login</button></p>
        <small>Administrator? <a href="{{ route('admin.login') }}" style="color:#0d6efd">Login here</a></small>
    </form>
</div>
@endsection
