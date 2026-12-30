@extends('layout')
@section('content')
<form class="filters" method="GET" action="{{ route('filter') }}">
    <select name="city" aria-label="City">
        <option value="">All cities</option>
        @foreach ($cities as $city)<option @selected(request()->route('city') === $city)>{{ $city }}</option>@endforeach
    </select>
    <select name="category" aria-label="Category">
        <option value="">All categories</option>
        @foreach ($categories as $parent)
            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
         
            @foreach ($parent->children as $child)
         <option value="{{ $child->id }}" @selected(request()->route('category')?->id === $child->id)>&nbsp;&nbsp;{{ $child->name }}</option> 
            @endforeach
        @endforeach
    </select>
    <button>Search</button>
</form>

<h1>{{ $title }}</h1>
<div class="grid">
    @forelse ($listings as $listing)
        <a class="card" href="{{ route('listings.show', $listing) }}">
            <strong>{{ $listing->name }}</strong>
            <span class="price">₹{{ number_format($listing->price, 2) }}</span>
            <span>{{ $listing->category->name }}, {{ $listing->city }}</span>
        </a>
    @empty
        <p>No listings found.</p>
    @endforelse
</div>
<p>
    @if ($listings->previousPageUrl())
        <a href="{{ $listings->previousPageUrl() }}">Previous</a>
    @endif
    @if ($listings->nextPageUrl())
        <a href="{{ $listings->nextPageUrl() }}">Next</a>
    @endif
</p>
@endsection
