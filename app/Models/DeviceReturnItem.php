<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_return_form_id',
        'device_type_id',
        'device_type_other_label',
        'device_brand_id',
        'device_model_id',
        'serial_number',
        'asset_code',
        'device_location_number',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | العلاقات
    |--------------------------------------------------------------------------
    */

    public function returnForm(): BelongsTo
    {
        return $this->belongsTo(DeviceReturnForm::class, 'device_return_form_id');
    }

    public function deviceType(): BelongsTo
    {
        return $this->belongsTo(DeviceType::class, 'device_type_id');
    }

    public function deviceBrand(): BelongsTo
    {
        return $this->belongsTo(DeviceBrand::class, 'device_brand_id');
    }

    public function deviceModel(): BelongsTo
    {
        return $this->belongsTo(DeviceModel::class, 'device_model_id');
    }

    /*
    |--------------------------------------------------------------------------
    | تسمية نوع الجهاز للعرض (تقارير / طباعة)
    |--------------------------------------------------------------------------
    | إذا كان النوع "أخرى" ومكتوب توضيح، نعرض التوضيح.
    | وإلا نعرض اسم النوع من جدول device_types.
    |--------------------------------------------------------------------------
    */

    public function getDeviceTypeLabelAttribute(): string
    {
        if ($this->device_type_other_label) {
            return $this->device_type_other_label;
        }

        return $this->deviceType->name ?? '-';
    }
}