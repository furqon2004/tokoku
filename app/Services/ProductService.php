<?php
namespace App\Services;

use App\Models\Product;
use Illuminate\Support\str;

class productService
{
    public function create(array $data)
    {
        $data['slug'] = Str::slug($data['name']);
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('products', 'public');
        }
        return Product::create($data);
    }
    public function update(Product $product, array $data)
    {
        if (isset($data['name'])) {
            $data['slug'] =str::slug($data['name']);
        }
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('products', 'public');
        }
        $product->update($data);
        return $product;
    }
}