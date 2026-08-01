<?php

namespace Database\Seeders;

use App\Models\Variant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
class VariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $variants = [
            [
                'name' => 'Small',
                'slug' => 'small',
            ],
            [
                'name' => 'Big',
                'slug' => 'big',
            ],
            [
                'name' => 'Jumbo',
                'slug' => 'jumbo',
            ],
        ];
        Schema::disableForeignKeyConstraints();
        foreach ($variants as $variant) {
            Variant::create($variant);
        }
        Schema::enableForeignKeyConstraints();
    }
}
