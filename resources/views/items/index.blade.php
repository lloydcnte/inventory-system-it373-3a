@extends('layouts.app')
@section('title', 'Items')
@section('content')
    <h1>Supply Room</h1>

    <div class="stats">
        <article>Total items <strong>{{ $totalItems }}</strong></article>
        <article>Low stock <strong>{{ $lowStock }}</strong></article>
        <article>Stock value <strong>₱{{ number_format($totalValue, 2) }}</strong></article>
    </div>

    <form method="GET" action="{{ route('items.index') }}" class="filters">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search item name">
        <select name="category">
            <option value="">All categories</option>
            @foreach (\App\Models\Item::CATEGORIES as $option)
                <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <button type="submit">Search</button>
    </form>

    <table class="striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₱{{ number_format($item->price, 2) }}</td>
                    <td>
                        @if ($item->quantity <= \App\Models\Item::LOW_STOCK)
                            <span class="badge low">Low stock</span>
                        @else
                            <span class="badge ok">In stock</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('items.edit', $item) }}">Edit</a>
                            <form method="POST" action="{{ route('items.destroy', $item) }}"
                                onsubmit="return confirm('Delete this item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $items->links('pagination::bootstrap-4') }}
@endsection
