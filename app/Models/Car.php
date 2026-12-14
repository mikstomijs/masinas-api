<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    /** @use HasFactory<\Database\Factories\CarFactory> */
    use HasFactory;
    protected $fillable = ['title', 'description', 'price', 'brand', 'model', 'year', 'mileage', 'fuel', 'transmission'];



    public function images() {
        return $this->hasMany(CarImage::class);
    }

    public function main() {
        return $this->hasOne(CarImage::class)->where('is_main', true);
    }
}
