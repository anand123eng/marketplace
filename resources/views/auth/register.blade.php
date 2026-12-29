@extends('layout')
@section('content')
<h1>Create account</h1>
<form class="box" method="POST" action="{{ route('register') }}">
    @csrf
    <label>Name <input name="name" value="{{ old('name') }}" required></label>
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password (8+ characters) <input type="password" name="password" required></label>
    <label>Confirm password <input type="password" name="password_confirmation" required></label>
    <button>Register</button>
</form>
@endsection
