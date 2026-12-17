<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarImage extends Model
{
    /** @use HasFactory<\Database\Factories\CarImageFactory> */
    use HasFactory;
    
    protected $fillable = ['car_id', 'image_path', 'is_main'];

    function car() {
        return $this->belongsTo(Car::class);
    }

    protected $appends = ['image_url'];

    public function getImageUrlAttribute() {
        return config('app.url') . '/api/images/' . $this->image_path;
    }
}
