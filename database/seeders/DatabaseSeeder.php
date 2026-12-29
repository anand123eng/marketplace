<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Electronics' => ['Mobiles', 'Laptops', 'TVs'],
            'Vehicles' => ['Cars', 'Bikes', 'Scooters'],
            'Furniture' => ['Beds', 'Tables', 'Chairs'],
            'Services' => ['Home Repair', 'Tuition', 'Cleaning'],
        ];

        foreach ($data as $name => $children) {
            $parent = Category::firstOrCreate(['name' => $name, 'parent_id' => null]);
            foreach ($children as $child) {
                Category::firstOrCreate(['name' => $child, 'parent_id' => $parent->id]);
            }
        }
    }
}
