<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [];
        foreach (['North Office Supplies', 'Desert Tech Trading', 'Hail Workspace Goods'] as $i => $name) {
            $suppliers[] = Supplier::firstOrCreate(['email' => 'supplier'.($i + 1).'@example.com'], ['name' => $name, 'phone' => '050000000'.($i + 1)]);
        }
        $names = ['A5 Notebook', 'Blue Pen Set', 'Desk Organiser', 'Sticky Notes', 'Document Folder', 'Desk Lamp', 'USB-C Cable', 'Wireless Mouse',
            'Keyboard', 'Laptop Stand', 'HDMI Cable', 'USB Hub', 'Office Chair', 'Standing Desk', 'Monitor Riser', 'Storage Box',
            'Whiteboard Markers', 'Paper Pack', 'Desk Mat', 'Cable Clips', 'Water Bottle', 'Label Roll', 'Clipboard', 'Calculator', 'Stapler', 'Envelope Pack'];
        foreach ($names as $i => $name) {
            Product::firstOrCreate(['sku' => 'DEMO-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                ['supplier_id' => $suppliers[$i % 3]->id, 'name' => $name, 'description' => 'Fictional demonstration inventory item.',
                    'price' => number_format(12.5 + $i * 7.25, 2, '.', ''), 'quantity' => ($i * 7) % 43]);
        }
    }
}
