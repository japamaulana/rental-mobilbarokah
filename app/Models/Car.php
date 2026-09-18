<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = ['name', 'year', 'transmission', 'price_per_day', 'image'];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        // Try storage first (new uploads)
        if (file_exists(public_path('storage/cars/' . $this->image))) {
            return asset('storage/cars/' . $this->image);
        }

        // Fallback to old images folder
        return asset('images/cars/' . $this->image);
    }
}
