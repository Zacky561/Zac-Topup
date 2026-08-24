<?php 

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $efotball = Category::create([
            'name' => 'eFotball',
            'slug' => 'efotball',
            'thumbnail' => 'efotball.jpg'
        ]);

        $mlbb = Category::create([
            'name' => 'Mobile Legends' ,
            'slug' => 'mobile-legends',
            'thumbnail' => 'mlbb.jpg'
        ]);


        Product::create([
            'category_id' => $efotball->id,
            'name' => '1040 eFotball Coins',
            'price' => 150000,
        ]);

        Product::create([
            'category_id' => $efotball->id,
            'name' => '3280 eFotball Coins',
            'price' => 450000,
        ]);

        Product::create([
            'category_id' => $mlbb->id,
            'name' => '86 Diamonds',
            'price' => '20000',
        ]);

        Product::create([
            'category_id' => $mlbb->id,
            'name' => '172 Diamonds',
            'price' => '40000',
        ]);

        Product::create([
            'category_id' => $mlbb->id,
            'name' => '240 Diamonds',
            'price' => '70000',
        ]);






    }
}