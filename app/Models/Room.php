<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    // 1. Tell Laravel the exact table name
    protected $table = 'rooms';

    // 2. Tell Laravel your custom Primary Key
    protected $primaryKey = 'room_id';

    // 3. Define which columns can be saved/filled
    protected $fillable = [
        'house_id',
        'room_type',
        'room_number',
        'price',
        'capacity',
        'available_slots',
        'status',
        'has_kitchen',
        'has_cr',
        'has_wifi',
        'water_included',
        'ormeco_included',
    ];

    /**
     * Relationship: A Room belongs to a Boarding House.
     * This allows $room->house->name to work on the Tenant Dashboard.
     */
    public function house()
    {
        return $this->belongsTo(BoardingHouse::class, 'house_id', 'house_id');
    }

    /**
     * Relationship: A Room can have many Reservations.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'room_id', 'room_id');
    }
}