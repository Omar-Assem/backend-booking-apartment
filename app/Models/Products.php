<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    //
    protected $fillable = [
        'name',
        'description',
        'price',
        'city',
        'comments',
        'stars',
        'review',
        'image',
        'location',
        'user_id',
        'host'
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if ($this->image) {

            return asset('storage/' . $this->image);
        }
        return null;
    }
    public function images()
    {
        return $this->hasMany(Image::class);
    }
    
}
