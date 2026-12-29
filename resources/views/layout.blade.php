<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LocalBazaar</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header>
    <a class="logo" href="{{ route('home') }}">LocalBazaar</a>
    <nav>
        @auth
            <a href="{{ route('listings.create') }}">Add listing</a>
            <a href="{{ route('listings.mine') }}">My listings</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
        @else
            <a href="{{ route('login') }}">Log in</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
</header>
<main>
    @if (session('status'))
        <p class="notice">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    @yield('content')
</main>
</body>
</html>
