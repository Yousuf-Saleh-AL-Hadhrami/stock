<?php

namespace App\Models;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Model;

class SchoolDeviceOrder extends Model
{
    protected $table = 'school_device_orders';

    public $timestamps = false; // لأنك ما أضفت updated_at

    protected $fillable = [
        'school_id',
        'device_type_id',
        'request_type',
        'facility_id',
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


public function facility()
{
    return $this->belongsTo(Facility::class);
}

}