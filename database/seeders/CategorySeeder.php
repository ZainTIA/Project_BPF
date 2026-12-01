<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Kaos',
            'Kemeja',
            'Celana',
            'Jaket',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => 'Koleksi thrift ' . $name,
                    'is_active' => true,
                ]
            );
        }

        Category::whereNotIn('slug', [
            'Kaos',
            'kemeja',
            'celana',
            'jaket',
        ])->update(['is_active' => false]);
    }
}
