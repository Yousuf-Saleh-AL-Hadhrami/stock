<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeDeviceOrder extends Model
{
    protected $table = 'employee_device_orders';

    public $timestamps = false; // لأنك تستخدم created_at فقط (بدون updated_at)

    protected $fillable = [
        'employee_name',
        'job_number',
        'department_id',
        'section_id',
        'employee_status',
        'device_type_id',
        'request_type',
        'correspondence_no',
        'order_date',
        'received_status',
        'date_received',
        'notes',
        'created_at',
    ];

    public function deviceType()
{
    return $this->belongsTo(DeviceType::class);
}


public function department()
{
    return $this->belongsTo(Department::class);
}


public function section()
{
    return $this->belongsTo(Section::class);
}



}