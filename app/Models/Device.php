<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Device extends Model
{
    protected $fillable = [
        'device_brand_id',
        'device_model_id',
        'serial_number',
        'status',
        'notes',
    ];

    // الجهاز يتبع موديل واحد
    public function model()
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }

    // جميع تقارير الجهاز
    public function reports(): HasMany
    {
        return $this->hasMany(DeviceReport::class);
    }

    // أحدث تقرير للجهاز
    public function latestReport(): HasOne
    {
        return $this->hasOne(DeviceReport::class)->latestOfMany();
    }

    // طلبات فحص الجهاز
    public function scanRequests(): HasMany
    {
        return $this->hasMany(ScanRequest::class);
    }

    // جميع حركات الجهاز
    public function movements()
    {
        return $this->hasMany(DeviceMovement::class);
    }

    // آخر حركة للجهاز
    public function latestMovement()
    {
        return $this->hasOne(DeviceMovement::class)
            ->latestOfMany('moved_at');
    }

    // اسم الجهاز
    protected function name(): Attribute
    {
        return Attribute::make(
            get: function () {
                return ($this->model->name ?? 'Unknown')
                    . ' - ' .
                    ($this->serial_number ?? 'No SN');
            }
        );
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isDamaged()
    {
        return $this->status === 'damaged';
    }

    public function isInRepair()
    {
        return $this->status === 'in_repair';
    }

    public function isLost()
    {
        return $this->status === 'lost';
    }
}
