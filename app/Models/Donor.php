<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    // ✅ Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'email',
        'phone',
        'blood_group',
        'city',
    ];
}
