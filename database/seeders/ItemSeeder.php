<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // [name, category, quantity, price]
        $items = [
            ['Yellow Pad Paper', 'Paper', 40, 38.00],
            ['Intermediate Pad', 'Paper', 65, 28.50],
            ['Composition Notebook', 'Paper', 120, 22.00],
            ['Long Bond Paper (ream)', 'Paper', 8, 265.00],
            ['Black Ballpen', 'Writing', 200, 9.00],
            ['Mongol Pencil No. 2', 'Writing', 150, 12.00],
            ['Permanent Marker', 'Writing', 6, 35.00],
            ['Highlighter', 'Writing', 45, 30.00],
            ['Crayons (24 colors)', 'Art Materials', 30, 75.00],
            ['Watercolor Set', 'Art Materials', 9, 120.00],
            ['Oil Pastel (16 colors)', 'Art Materials', 25, 85.00],
            ['Colored Paper (pack)', 'Art Materials', 50, 32.00],
            ['Ruler (12 inches)', 'Tools', 70, 15.00],
            ['Scissors', 'Tools', 35, 42.00],
            ['Stapler', 'Tools', 5, 95.00],
            ['Glue (130 g)', 'Tools', 55, 40.00],
            ['Plastic Envelope', 'Others', 90, 18.00],
            ['ID Lace', 'Others', 10, 25.00],
        ];

        foreach ($items as [$name, $category, $quantity, $price]) {
            Item::updateOrCreate(
                ['name' => $name],
                compact('category', 'quantity', 'price')
            );
        }
    }
}
