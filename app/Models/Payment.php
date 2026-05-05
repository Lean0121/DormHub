<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Reservation;

class Payment extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'payment_id';

    protected $fillable = [
        'res_id',
        'amount',
        'proof_path',
        'status',
        'payment_date',
        'payment_type',
        'payment_method'
    ];

    // Relationship: A payment belongs to a reservation
    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'res_id', 'res_id');
    }
}