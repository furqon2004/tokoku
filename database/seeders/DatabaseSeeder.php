<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\VendorProfile;
use Database\Factories\VendorProfileFactory;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $categories = collect();

        for ($i = 1; $i <= 10; $i++) {
            $parent = Category::create([
                'name' => "Kategori $i",
                'parent_id' => null
            ]);

            for ($j = 1; $j <= 2; $j++) {
                $child = Category::create([
                    'name' => "Sub $i.$j",
                    'parent_id' => $parent->id
                ]);

                for ($k = 1; $k <= 2; $k++) {
                    $categories->push(
                        Category::create([
                            'name' => "Sub $i.$j.$k",
                            'parent_id' => $child->id
                        ])
                    );
                }
            }
        }

        $categoryIds = $categories->pluck('id')->toArray();
        $vendors = User::factory(10)->create(['role' => 'vendor']);
        $customers = User::factory(100)->create(['role' => 'customer']);

        $vendors->each(function (User $vendor) {
            VendorProfile::factory()->create([
                'user_id' => $vendor->id,
            ]);
        });
        
        $vendorIds = $vendors->pluck('id')->toArray();
        $products = Product::factory(500)->create([
            'vendor_id' => fn() => $vendorIds[array_rand($vendorIds)],
            'category_id' => fn() => $categoryIds[array_rand($categoryIds)],
        ]);

        $productsCollection = $products->pluck('id');
        $customersCollection = $customers->pluck('id');
        
        foreach (range(1, 500) as $i) {
            $order = Order::create([
                'user_id' => $customersCollection->random(),
                'total_price' => 0,
                'status' => 'pending',
            ]);

            $itemsCount = rand(1, 5);
            $orderItems = [];
            $total = 0;

            foreach (range(1, $itemsCount) as $x) {
                $productId = $productsCollection->random();
                $product = $products->firstWhere('id', $productId);

                $qty = rand(1, 3);

                $orderItems[] = [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $product->price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $total += $product->price * $qty;
            }
            OrderItem::insert($orderItems);

            $order->update(['total_price' => $total]);
        }
        
        Review::factory(1000)->create([
            'user_id' => fn() => $customersCollection->random(),
            'product_id' => fn() => $productsCollection->random(),
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}