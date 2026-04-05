<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
        ['name' => 'برمجة ويب', 'color' => '#1abc9c'],
        ['name' => 'شبكات', 'color' => '#3498db'],
        ['name' => 'قواعد بيانات', 'color' => '#e74c3c'],
        ['name' => 'تفاضل وتكامل', 'color' => '#f1c40f'],
        ['name' => 'قران', 'color' => '#9b59b6'], 
    ];

    foreach ($categories as $cat) {
        \App\Models\Category::create($cat);
    }
    }
}
