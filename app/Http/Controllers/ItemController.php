<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();

        $items = Item::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        $totalItems = Item::count();
        $lowStock = Item::where('quantity', '<=', Item::LOW_STOCK)->count();
        $totalValue = Item::all()->sum(fn ($item) => $item->quantity * $item->price);

        return view('items.index', compact(
            'items', 'search', 'category', 'totalItems', 'lowStock', 'totalValue'
        ));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(StoreItemRequest $request)
    {
        Item::create($request->validated());

        return redirect()->route('items.index')->with('success', 'Item added.');
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(StoreItemRequest $request, Item $item)
    {
        $item->update($request->validated());

        return redirect()->route('items.index')->with('success', 'Item updated.');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item deleted.');
    }
}
