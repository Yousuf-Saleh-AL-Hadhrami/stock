<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $table = 'facilities';

    public $timestamps = false; // لأنك ما أضفت updated_at

    protected $fillable = [
        'facility_name',
        'created_at',
        'updated_at',
    ];
}
