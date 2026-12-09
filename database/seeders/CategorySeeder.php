<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Milk Tea',
                'slug' => 'milk-tea',
                'description' => 'Berbagai pilihan teh susu yang creamy dan lezat',
            ],
            [
                'name' => 'Signature Tea',
                'slug' => 'signature-tea',
                'description' => 'Teh khas dari Teafy dengan rasa yang unik',
            ],
            [
                'name' => 'Fruity Tea',
                'slug' => 'fruity-tea',
                'description' => 'Teh dengan paduan buah segar yang menyegarkan',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}