<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'is_active', 'image'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) return null;
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        return '/storage/' . $this->image;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class, 'product_id')->where('is_primary', true);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        if ($this->relationLoaded('primaryImage')) {
            $array['primary_image'] = $this->primaryImage ? [
                'image_url' => $this->primaryImage->image_url
            ] : null;
        }
        if ($this->relationLoaded('images')) {
            $array['images'] = $this->images->map(fn($img) => ['image_url' => $img->image_url]);
        }
        return $array;
    }
}
