<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('products')->truncate();

        $products = [
            [
                'name' => 'Orenji',
                'slug' => 'orenji',
                'description' => 'thaitea original',
                'category_id' => 2,
            ],
            [
                'name' => 'Gurin',
                'slug' => 'gurin',
                'description' => 'thaitea hijau',
                'category_id' => 2,
            ],
            [
                'name' => 'Regal',
                'slug' => 'regal',
                'description' => 'minuman biskuit susu',
                'category_id' => 2,
            ],
            [
                'name' => 'Kakao',
                'slug' => 'kakao',
                'description' => 'es coklat creamy',
                'category_id' => 2,
            ],
            [
                'name' => 'Lecy Tea',
                'slug' => 'lecy-tea',
                'description' => 'minuman teh rasa leci dengan buah leci',
                'category_id' => 2,
            ],
            [
                'name' => 'Green Lime',
                'slug' => 'green-lime',
                'description' => 'minuman teh hijau rasa jeruk',
                'category_id' => 2,
            ],
            [
                'name' => 'Tea',
                'slug' => 'tea',
                'description' => 'minuman teh segar',
                'category_id' => 2,
            ],
             [
                'name' => 'Lemon Tea',
                'slug' => 'lemon-tea',
                'description' => 'minuman teh lemon segar',
                'category_id' => 2,
            ],
             [
                'name' => 'Strawberry Tea',
                'slug' => 'strawberry-tea',
                'description' => 'minuman teh stroberi segar',
                'category_id' => 2,
            ],
            [
                'name' => 'Matcha',
                'slug' => 'matcha',
                'description' => 'minuman matcha creamy nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Strawberry Yakult',
                'slug' => 'strawberry-yakult',
                'description' => 'minuman strawberry yakult nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Capcin',
                'slug' => 'capcin',
                'description' => 'minuman capucino cincau nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Mango Milk',
                'slug' => 'mango-milk',
                'description' => 'minuman mangga milk nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Avocado Milk',
                'slug' => 'avocado-milk',
                'description' => 'minuman alpukat milk nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Taro Milk',
                'slug' => 'taro-milk',
                'description' => 'minuman taro milk nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Strawberry Milk',
                'slug' => 'strawberry-milk',
                'description' => 'minuman stroberi milk nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Americano',
                'slug' => 'americano',
                'description' => 'minuman kopi americano',
                'category_id' => 2,
            ],
            [
                'name' => 'Cappucino',
                'slug' => 'cappucino',
                'description' => 'minuman kopi susu creamy nikmat',
                'category_id' => 2,
            ],
             [
                'name' => 'Aren Latte',
                'slug' => 'aren-latte',
                'description' => 'minuman kopi aren latte nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Butterscotch Coffee',
                'slug' => 'butterscotch-coffee',
                'description' => 'minuman kopi butterscotch nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Caramel Coffee',
                'slug' => 'caramel-coffee',
                'description' => 'minuman kopi caramel nikmat',
                'category_id' => 2,
            ],
            [
                'name' => 'Kebab Sapi',
                'slug' => 'kebab-sapi',
                'description' => 'Kebab daging sapi dan sayuran',
                'category_id' => 1,
            ],
            [
                'name' => 'Kebab Mozza',
                'slug' => 'kebab-mozza',
                'description' => 'Kebab daging sapi dan keju mozarella',
                'category_id' => 1,
            ],
            [
                'name' => 'Kebab Tuna',
                'slug' => 'kebab-tuna',
                'description' => 'Kebab daging tuna dan sayuran',
                'category_id' => 1,
            ],
            [
                'name' => 'Kebab Telur',
                'slug' => 'kebab-telur',
                'description' => 'Kebab telur dan sayuran',
                'category_id' => 1,
            ],
            [
                'name' => 'Burger Telur',
                'slug' => 'burger-telur',
                'description' => 'Burger isi scramble egg dan sayuran',
                'category_id' => 1,
            ],
            [
                'name' => 'Chicken Burger',
                'slug' => 'chicken-burger',
                'description' => 'Burger isi patties daging ayam dan sayuran',
                'category_id' => 1,
            ],
            [
                'name' => 'Beef Burger',
                'slug' => 'beef-burger',
                'description' => 'Burger isi patties daging sapi dan sayuran',
                'category_id' => 1,
            ],
            [
                'name' => 'Roti Maryam',
                'slug' => 'roti-maryam',
                'description' => 'Roti maryam khas timur tengah',
                'category_id' => 1,
            ],

        ];

        foreach($products as $product ){
            \App\Models\Product::create([
                'name' => $product['name'],
                'slug' => $product['slug'],
                'description' => $product['description'],
                'category_id' => $product['category_id'],
                'created_at' => now(),
            ]);
        }

        Schema::enableForeignKeyConstraints();

    }
}
