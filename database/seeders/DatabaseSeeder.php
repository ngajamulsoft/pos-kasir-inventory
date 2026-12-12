<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(LaratrustSeeder::class);
        $this->call(ProductCategorySeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(VariantSeeder::class);
        $this->call(ProductDetailSeeder::class);
        $this->call(HeaderSeeder::class);
        $this->call(AboutSeeder::class);
        $this->call(ImageSliderSeeder::class);
        $this->call(FooterSeeder::class);
        $this->call(SupplierSeeder::class);
        $this->call(RawMaterialSeeder::class);
        $this->call(PurchaseSeeder::class);
    }
}
