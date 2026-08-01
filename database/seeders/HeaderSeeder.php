<?php

namespace Database\Seeders;

use App\Models\cms\Header;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
class HeaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Header::create([
            'title1' => 'Fuel Your Day With',
            'title2' => 'Flavor That Matters',
            'subtitle' => 'Freshly crafted meals and beverages to energize body'
        ]);
    }
}
