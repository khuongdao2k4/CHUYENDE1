<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo danh mục mẫu
        $categories = [
            ['name' => 'Điện thoại',  'description' => 'Các loại điện thoại di động'],
            ['name' => 'Laptop',       'description' => 'Máy tính xách tay'],
            ['name' => 'Phụ kiện',    'description' => 'Phụ kiện điện tử'],
            ['name' => 'Máy tính bảng','description' => 'Tablet các loại'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Tạo sản phẩm mẫu
        $products = [
            ['name' => 'iPhone 15 Pro', 'price' => 29990000, 'quantity' => 50, 'category_id' => 1],
            ['name' => 'Samsung Galaxy S24', 'price' => 22990000, 'quantity' => 30, 'category_id' => 1],
            ['name' => 'MacBook Air M2', 'price' => 32990000, 'quantity' => 20, 'category_id' => 2],
            ['name' => 'Dell XPS 13', 'price' => 25990000, 'quantity' => 15, 'category_id' => 2],
            ['name' => 'AirPods Pro', 'price' => 6490000, 'quantity' => 100, 'category_id' => 3],
            ['name' => 'iPad Pro 12.9', 'price' => 27990000, 'quantity' => 25, 'category_id' => 4],
            ['name' => 'Cáp USB-C', 'price' => 290000, 'quantity' => 200, 'category_id' => 3],
            ['name' => 'Xiaomi Pad 6', 'price' => 8990000, 'quantity' => 40, 'category_id' => 4],
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}
