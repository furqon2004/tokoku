<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\User;

class ProductFactory extends Factory
{

    public function definition()
    {
        static $vendors;
        static $categories;

        if (!$vendors) {
            $vendors = User::where('role', 'vendor')->pluck('id')->toArray();
        }

        if (!$categories) {
            $categories = Category::pluck('id')->toArray();
        }

        $stock = $this->faker->numberBetween(0, 100);

        return [
            'vendor_id' => $this->faker->randomElement($vendors),
            'category_id' => $this->faker->randomElement($categories),
            'name' => $this->faker->words(3, true),
            'slug' => $this->faker->unique()->slug(),
            'price' => $this->faker->numberBetween(10000, 500000),
            'image' => 'products/' . $this->faker->uuid . '.jpg',
            'description' => $this->faker->paragraph(4),
            'stock' => $stock,
            'status' => $stock > 0 ? 'active' : 'suspended',
        ];
    }

}
