<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceBrand extends Model
{
    protected $fillable = [
        'device_type_id',
        'name',
        'description',
        'created_at',
        'updated_at',
    ];

  public function deviceType()
{
    return $this->belongsTo(DeviceType::class);
}

public function models()
{
    return $this->hasMany(DeviceModel::class, 'brand_id');
}


}
