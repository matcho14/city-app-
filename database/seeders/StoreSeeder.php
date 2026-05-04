<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $city = \App\Models\City::first();
        $category = \App\Models\Category::first();

        \App\Models\Store::create([
            'name' => 'مطعم البركة',
            'slug' => 'al-baraka-restaurant',
            'description' => 'أفضل المشويات في المدينة',
            'category_id' => $category->id,
            'city_id' => $city->id,
            'address' => 'شارع الجلاء، بنها',
            'phone' => '0123456789',
        ]);
    }
}
