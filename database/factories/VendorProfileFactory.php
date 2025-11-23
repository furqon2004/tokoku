<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

class VendorProfileFactory extends Factory
{
    protected $model = VendorProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(), 
            'phone' => $this->faker->unique()->phoneNumber(), 
            'store_name' => $this->faker->unique()->company() . ' Store',
            'address' => $this->faker->address(),
        ];
    }

    public function forVendorUser(): Factory
    {
        return $this->for(
            User::factory()->state(['role' => 'vendor']),
            'user'
        );
    }
}