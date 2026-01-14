<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(5)->create()->each(function ($user) {
            // Creamos categorías en memoria y luego las guardamos a través de la relación del usuario
            $categories = Category::factory(5)->make();
            $user->categories()->saveMany($categories);

            $categories->each(function ($category) use ($user) {
                $expenses = Expense::factory(7)->make([
                    'category_id' => $category->id,
                ]);

                $user->expenses()->saveMany($expenses);
            });
        });
    }
}
