<?php

namespace App\Models;

use App\Models\DeviceModel;
use Illuminate\Database\Eloquent\Model;

class DeviceType extends Model
{
    protected $table = 'device_types';

    protected $fillable = [
        'name',
        'description',
        'created_at',
        'updated_at',
    ];

    // Device Type → Device Models
   
    public function deviceModels()
{
    return $this->hasMany(DeviceModel::class);
}

}
