<?php

namespace Database\Seeders;
use App\Models\cms\Footer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $footerData = [
            [
                'title' => 'kedaithaitealmj',
                'link' => 'https://www.instagram.com/kedaithaitealmj/'
            ],
            [
                'title' => 'kedaithaitealmj',
                'link' => 'https://www.facebook.com/kedaithaitealmj'
            ],
            [
                'title' => 'kedaithaitealmj',
                'link' => 'https://www.tiktok.com/@kedaithaitealmj'
            ]
        ];

        foreach ($footerData as $data) {
            Footer::create($data);
        }
    }
}
