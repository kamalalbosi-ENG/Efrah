<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider_id',
        'service_type', 
        'service_id', 
        'customer_name', 
        'phone', 
        'email', 
        'booking_date', 
        'occasion_type', 
        'gender', 
        'notes', 
        'status',
        'payment_receipt',
        'payment_status',
        'paid_amount'
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }
}
