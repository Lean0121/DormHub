<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Room;
use App\Models\User;
use App\Models\Payment;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'res_id';

    protected $fillable = [
        'user_id',
        'room_id',
        'move_in_date',
        'status',
        'advance_amount',
        'deposit_amount',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id', 'room_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'res_id', 'res_id');
    }
}
