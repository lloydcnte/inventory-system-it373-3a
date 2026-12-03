@extends('layouts.app')
@section('title', 'Edit Item')
@section('content')
    <h1>Edit Item</h1>
    <form method="POST" action="{{ route('items.update', $item) }}">
        @csrf
        @method('PUT')
        <label>Name
            <input type="text" name="name" value="{{ old('name', $item->name) }}" @error('name') aria-invalid="true" @enderror>
        </label>
        @error('name')
            <small>{{ $message }}</small>
        @enderror
        <label>Category
            <select name="category" @error('category') aria-invalid="true" @enderror>
                <option value="">Choose a category</option>
                @foreach (\App\Models\Item::CATEGORIES as $option)
                    <option value="{{ $option }}" @selected(old('category', $item->category) === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </label>
        @error('category')
            <small>{{ $message }}</small>
        @enderror
        <label>Quantity
            <input type="number" step="1" name="quantity" value="{{ old('quantity', $item->quantity) }}" @error('quantity') aria-invalid="true" @enderror>
        </label>
        @error('quantity')
            <small>{{ $message }}</small>
        @enderror
        <label>Price
            <input type="number" step="0.01" name="price" value="{{ old('price', $item->price) }}" @error('price') aria-invalid="true" @enderror>
        </label>
        @error('price')
            <small>{{ $message }}</small>
        @enderror
        <button type="submit">Update</button>
    </form>
@endsection
