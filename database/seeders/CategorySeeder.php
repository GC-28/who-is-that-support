<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'バグ・不具合'],
            ['name' => '操作・UI'],
            ['name' => 'ゲームバランス'],
            ['name' => '改善要望'],
            ['name' => 'その他'],
        ]);
    }
}
