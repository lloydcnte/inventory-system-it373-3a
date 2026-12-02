<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = [
            ['id' => 1, 'name' => 'Laptop', 'quantity' => 10, 'price' => 45000],
            ['id' => 2, 'name' => 'Mouse', 'quantity' => 50, 'price' => 350],
            ['id' => 3, 'name' => 'Keyboard', 'quantity' => 30, 'price' => 800],
        ];

        return view('items.index', ['items' => $items]);
    }
}