<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardingHouse extends Model
{
    protected $table = 'boarding_houses';

    protected $primaryKey = 'house_id';

    protected $fillable = [
        'user_id',
        'name',
        'address',
        'description',
        'image_url',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class, 'house_id', 'house_id');
    }
}