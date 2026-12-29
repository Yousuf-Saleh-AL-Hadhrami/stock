<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceReport extends Model
{
    protected $fillable = [
        'device_id',
        'serial_number',
        'hostname',
        'os',
        'free_ram_mb',
        'free_disk_gb',
        'username',
        'full_name',
        'ip_address',
        'mac_address',
        'cpu_name',
        'total_ram_mb',
        'total_disk_gb',
        'report_type',
    ];

    protected $casts = [
        'free_ram_mb' => 'integer',
        'free_disk_gb' => 'integer',
        'total_ram_mb' => 'integer',
        'total_disk_gb' => 'integer',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }


}
