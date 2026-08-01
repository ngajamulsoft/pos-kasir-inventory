<?php

namespace Database\Seeders;

use App\Models\cms\ImageSlider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImageSliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [
            [
                'image' => 'https://placehold.co/200x200',
                'title' => 'Image Slider 1',
                'description' => 'Description for Image Slider 1'
            ],
            [
                'image' => 'https://placehold.co/200x200',
                'title' => 'Image Slider 2',
                'description' => 'Description for Image Slider 2'
            ],
            [
                'image' => 'https://placehold.co/200x200',
                'title' => 'Image Slider 3',
                'description' => 'Description for Image Slider 3'
            ]
        ];

        foreach ($images as $image) {
            ImageSlider::create($image);
        }
    }
}
