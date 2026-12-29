@extends('layout')
@section('content')
<article class="box wide">
    <h1>{{ $listing->name }}</h1>
    <p class="price">₹{{ number_format($listing->price, 2) }}</p>
    <p>Type: {{ ucfirst($listing->type) }}</p>
    <p>Category:
        <a href="{{ route('category', $listing->category->parent_id) }}">{{ $listing->category->parent->name }}</a>,
        <a href="{{ route('category', $listing->category_id) }}">{{ $listing->category->name }}</a>
    </p>
    <p>Location: {{ $listing->area }}, <a href="{{ route('city', $listing->city) }}">{{ $listing->city }}</a>,
        {{ $listing->state }}, {{ $listing->country }}</p>
    <p class="desc">{{ $listing->description }}</p>
    <p>Posted by {{ $listing->user->name }}</p>

    @if (auth()->id() === $listing->user_id)
        <a href="{{ route('listings.edit', $listing) }}">Edit</a>
        <form method="POST" action="{{ route('listings.destroy', $listing) }}" onsubmit="return confirm('Delete this listing?')">
            @csrf @method('DELETE')
            <button>Delete</button>
        </form>
    @endif
</article>
@endsection
