@extends('layouts.app')
@section('title', $item->name)
@section('content')
    <h1>{{ $item->name }}</h1>
    <p>Category: {{ $item->category }}</p>
    <p>Quantity: {{ $item->quantity }}</p>
    <p>Price: ₱{{ number_format($item->price, 2) }}</p>
    <a href="{{ route('items.edit', $item) }}">Edit this item</a>
@endsection
