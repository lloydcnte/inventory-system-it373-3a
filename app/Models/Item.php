<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    public const CATEGORIES = ['Paper', 'Writing', 'Art Materials', 'Tools', 'Others'];

    // Items with this quantity or lower are marked "Low stock"
    public const LOW_STOCK = 10;

    protected $fillable = ['name', 'category', 'quantity', 'price'];
}
