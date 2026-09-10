<?php

namespace App\Models;

use App\Models\DeviceReturnItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeviceReturnForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'custody_form_id',
        'correspondence_no',
        'form_date',
        'employee_name',
        'job_number',
        'civil_number',
        'job_title',
        'receiving_entity_type',
        'school_id',
        'department_id',
        'section_id',
        'return_reason',
        'return_reason_other',
        'employee_acknowledged_files_transferred',
        'employee_signature',
        'employee_signed_at',
        'received_by_user_id',
        'received_by_name',
        'received_by_signature',
        'received_by_signed_at',
        'approved_by_name',
        'approved_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'form_date' => 'date',
        'employee_acknowledged_files_transferred' => 'boolean',
        'employee_signed_at' => 'datetime',
        'received_by_signed_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | العلاقات
    |--------------------------------------------------------------------------
    */

    public function custodyForm(): BelongsTo
    {
        return $this->belongsTo(CustodyForm::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function receivedByUser(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'received_by_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(DeviceReturnItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    // رابط عرض صورة توقيع الموظف المُرجع
    public function getEmployeeSignatureUrlAttribute(): ?string
    {
        return $this->employee_signature
            ? \Storage::disk('public')->url($this->employee_signature)
            : null;
    }

    // رابط عرض صورة توقيع مستلم الجهاز
    public function getReceivedBySignatureUrlAttribute(): ?string
    {
        return $this->received_by_signature
            ? \Storage::disk('public')->url($this->received_by_signature)
            : null;
    }
}
