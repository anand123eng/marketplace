@extends('layout')
@section('content')
<h1>{{ $listing->exists ? 'Edit listing' : 'Add listing' }}</h1>
<form class="box wide" method="POST"
      action="{{ $listing->exists ? route('listings.update', $listing) : route('listings.store') }}">
    @csrf
    @if ($listing->exists) @method('PUT') @endif

    <label>Type
        <select name="type" required>
            <option value="product" @selected(old('type', $listing->type) === 'product')>Product</option>
            <option value="service" @selected(old('type', $listing->type) === 'service')>Service</option>
        </select>
    </label>
    <label>Name <input name="name" value="{{ old('name', $listing->name) }}" required></label>
    <label>Description <textarea name="description" rows="5" required>{{ old('description', $listing->description) }}</textarea></label>
    <label>Category and subcategory
        <select name="category_id" required>
            <option value="">Choose one</option>
            @foreach ($categories as $parent)
                <optgroup label="{{ $parent->name }}">
                    @foreach ($parent->children as $child)
                        <option value="{{ $child->id }}" @selected(old('category_id', $listing->category_id) == $child->id)>{{ $child->name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </label>
    @foreach (['country' => 'Country', 'state' => 'State', 'city' => 'City', 'area' => 'Area'] as $field => $label)
        <label>{{ $label }} <input name="{{ $field }}" value="{{ old($field, $listing->$field) }}" required></label>
    @endforeach
    <label>Price (₹) <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $listing->price) }}" required></label>
    <button>{{ $listing->exists ? 'Save changes' : 'Publish listing' }}</button>
</form>
@endsection
