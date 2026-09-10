<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceMovement extends Model
{
    protected $fillable = [
        'device_id',
        'movement_type',
        'from_warehouse_id',
        'to_warehouse_id',
        'host_serial_number',
        'employee_id',
        'notes',
        'moved_at',
    ];

    protected $casts = [
        'moved_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }
}
