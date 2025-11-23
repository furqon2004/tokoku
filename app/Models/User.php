<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function profile()
    {
    return $this->hasOne(UserProfile::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class);
    }
    public function wishlist()
    {
        return $this->belongsToMany(Product::class, 'wishlist', 'user_id', 'product_id')->withTimestamps();
    }
    public function cartItems()
    {
        return $this->belongsToMany(Product::class, 'cart_items', 'user_id', 'product_id')
                    ->withPivot('quantity') 
                    ->withTimestamps();
    }
    public function orders()
    {
        return $this->hasMany(Order::class); 
    }


}
