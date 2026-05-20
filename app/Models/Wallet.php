<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_name',
        'phone_number',
        'account_number',
        'point_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
