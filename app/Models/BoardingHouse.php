<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class BoardingHouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'thumbnail', 'city_id', 'category_id', 
        'description', 'price', 'address'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bonuses()
    {
        return $this->hasMany(Bonus::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Transaction::class);
    }
}
