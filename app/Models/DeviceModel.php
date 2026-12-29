<?php

namespace App\Models;

use App\Models\Device;
use Illuminate\Database\Eloquent\Model;

class DeviceModel extends Model
{
    protected $fillable = [
        'name',
        'brand_id',
        'description',
        'created_at',
        'updated_at',
        'agent_uuid',
'agent_token_hash',
'hostname',

    ];

    // DeviceModel → DeviceType
    public function type()
    {
        return $this->belongsTo(DeviceType::class, 'device_type_id');
    }

        // كل موديل تابع لنوع جهاز واحد
    public function deviceType()
    {
        return $this->belongsTo(DeviceType::class);
    }


    // DeviceModel → Devices
    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function brand()
    {
        return $this->belongsTo(DeviceBrand::class, 'brand_id');
    }

    public function movements()
{
    return $this->hasMany(DeviceMovement::class);
}


public function latestMovement()
{
    return $this->hasOne(DeviceMovement::class)
        ->latestOfMany('moved_at');
}



}
