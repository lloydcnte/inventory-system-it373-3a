<?php

namespace App\Http\Controllers;

use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();

        return view('items.index', ['items' => $items]);
    }

    public function show($id)
    {
        $item = Item::findOrFail($id);

        return "Item #{$item->id}: {$item->name} ({$item->quantity} in stock)";
    }
}