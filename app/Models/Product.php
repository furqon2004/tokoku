<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{   
    use HasFactory;
    use SoftDeletes, HasSlug;
    protected $guarded = [] ;

    public function vendor() { 
        return $this->belongsTo(User::class ,'vendor_id');
     } 
     public function category() {
        return $this->belongsTo(Category::class);
    }
    public function reviews() {
        return $this->hasMany(Review::class);
    }
    public function getaverengeRatingAtribute(){
        return $this->reviews()->avg('rating');
    }
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('default/no-image.png');
        }

        return asset('storage/' . $this->image);
    }
    public function vendorProfile()
{
    return $this->hasOneThrough(
        VendorProfile::class,
        User::class,
        'id', 
        'user_id', 
        'vendor_id', 
        'id' 
    );
    
}

    public function autoStatus()
    {
        if ($this->stock <= 0) {
            $this->status = 'suspended';
        } elseif ($this->stock < 5) {
            $this->status = 'low_stock';
        } else {
            $this->status = 'active';
        }
    }


}
