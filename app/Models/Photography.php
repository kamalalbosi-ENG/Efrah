<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photography extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'image', 'phone', 'address', 'details', 'price', 'type_of_photography'];
}
