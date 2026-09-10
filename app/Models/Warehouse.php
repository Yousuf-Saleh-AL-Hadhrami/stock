<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{

    protected $fillable = [
        'name',
        'description',
    ];

    // Warehouse → Devices
    public function devices()
    {
        return $this->hasMany(Device::class);
    }


    public function movements()
{
    return $this->morphMany(DeviceMovement::class, 'assignedTo');
}

public function incomingMovements()
    {
        return $this->hasMany(
            DeviceMovement::class,
            'to_warehouse_id'
        );
    }

    public function outgoingMovements()
    {
        return $this->hasMany(
            DeviceMovement::class,
            'from_warehouse_id'
        );
    }
}
