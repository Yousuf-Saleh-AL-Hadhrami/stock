<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Section;
use App\Models\Department;
use App\Models\DeviceType;
use App\Models\DeviceBrand;
use App\Models\DeviceModel;

class CustodyForm extends Model
{
    protected $table = 'custody_forms';

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | مصدر العهدة
        |--------------------------------------------------------------------------
        */
        'source_type',
        'source_id',

        /*
        |--------------------------------------------------------------------------
        | نوع المستفيد
        |--------------------------------------------------------------------------
        */
        'beneficiary_type',

        /*
        |--------------------------------------------------------------------------
        | بيانات الموظف
        |--------------------------------------------------------------------------
        */
        'employee_name',
        'job_number',
        'civil_number',
        'job_title',

        /*
        |--------------------------------------------------------------------------
        | المدرسة
        |--------------------------------------------------------------------------
        */
        'school_id',

        /*
        |--------------------------------------------------------------------------
        | الدائرة والقسم
        |--------------------------------------------------------------------------
        */
        'department_id',
        'section_id',

        /*
        |--------------------------------------------------------------------------
        | بيانات الجهاز
        |--------------------------------------------------------------------------
        */
        'device_type_id',
        'device_brand_id',
        'device_model_id',

        'serial_number',
        'asset_code',
        'device_location_number',

        'device_condition',

        /*
        |--------------------------------------------------------------------------
        | بيانات العهدة
        |--------------------------------------------------------------------------
        */
        'custody_type',
        'issued_date',
        'temporary_until',

        /*
        |--------------------------------------------------------------------------
        | التسليم والاستلام
        |--------------------------------------------------------------------------
        */
        'delivered_by',
        'received_by',

        /*
        |--------------------------------------------------------------------------
        | التوقيع الإلكتروني
        |--------------------------------------------------------------------------
        */
          'recipient_signature',
          'receiver_signed_at',

        /*
        |--------------------------------------------------------------------------
        | ملاحظات
        |--------------------------------------------------------------------------
        */
        'notes',
    ];

    protected $casts = [

        'issued_date'        => 'date',

        'temporary_until'    => 'date',

        'receiver_signed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function deviceType()
    {
        return $this->belongsTo(DeviceType::class);
    }

    public function deviceBrand()
    {
        return $this->belongsTo(DeviceBrand::class);
    }

    public function deviceModel()
    {
        return $this->belongsTo(DeviceModel::class);
    }

    public function deliveredBy()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }

     public function deliveredByUser()
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getBeneficiaryTypeNameAttribute()
    {
        return match ($this->beneficiary_type) {

            'employee'   => 'موظف',

            'school'     => 'مدرسة',

            'department' => 'قسم',

            default      => '-',
        };
    }

    public function getSourceTypeNameAttribute()
    {
        return match ($this->source_type) {

            'direct' => 'عهدة مباشرة',

            'employee_order' => 'طلب موظف',

            'school_order' => 'طلب مدرسة',

            default => '-',
        };
    }

    public function getCustodyTypeNameAttribute()
    {
        return match ($this->custody_type) {

            'permanent' => 'دائمة',

            'temporary' => 'مؤقتة',

            default => '-',
        };
    }

    public function getDeviceConditionNameAttribute()
    {
        return match ($this->device_condition) {

            'new' => 'جديد',

            'used' => 'مستعمل',

            default => '-',
        };
    }

  public function getSignatureStatusAttribute()
{
    return !empty($this->recipient_signature)
        ? 'موقع'
        : 'غير موقع';
}
}