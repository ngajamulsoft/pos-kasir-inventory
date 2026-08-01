<?php

namespace Database\Seeders;

use App\Models\cms\About;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        About::create([
            'title' => 'We believe food is more than just fuel',
            'description' => 'Our journey started with mission to make meals simple but fulfill food needs. The Beverages fulfill the freshness and delicious taste.'
        ]);
    }
}
