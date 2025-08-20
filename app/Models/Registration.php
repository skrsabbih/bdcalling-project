<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $table = 'registrations';

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'permanent_address',
        'present_address',
        'nid',
        'registration_type',
        'photo',
        'nid_front',
        'nid_back',
    ];
}
