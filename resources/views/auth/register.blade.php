@extends('layouts.app')
@section('title', 'Student Registration')

@section('content')
<div class="card form-box">
    <h2>Student Registration</h2>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label for="name">Full Name</label>
        <input id="name" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <p><button class="btn btn-block" type="submit">Register</button></p>
    </form>
</div>
@endsection
