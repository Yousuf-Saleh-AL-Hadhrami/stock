<?php

namespace App\Listeners;

use App\Events\UpdateDeviceOrder;
use App\Models\EmployeeDeviceOrder;
use App\Models\SchoolDeviceOrder;

class UpdateDeviceOrderReceivedStatus
{
    public function handle(UpdateDeviceOrder $event): void
    {
        $custodyForm = $event->custodyForm;

        $sourceType = $custodyForm->source_type;
        $sourceId   = $custodyForm->source_id;

        // لا يوجد طلب أصلي مرتبط (إضافة مباشرة) -> ما في شي نحدّثه
        if (!$sourceId) {
            return;
        }

        $data = [
            'received_status' => 'received',
            'date_received'   => now(),
        ];

        match ($sourceType) {

            'employee_order' => EmployeeDeviceOrder::whereKey($sourceId)->update($data),

            'school_order' => SchoolDeviceOrder::whereKey($sourceId)->update($data),

            // 'direct' أو أي قيمة ثانية -> تجاهل
            default => null,
        };
    }
}