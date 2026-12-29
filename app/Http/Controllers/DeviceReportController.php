<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceReport;
use Illuminate\Http\Request;

class DeviceReportController extends Controller
{
    public function store(Request $request)
    {
        $token = config('services.agent.token');

        abort_unless(
            $token && hash_equals($token, (string) $request->bearerToken()),
            401
        );

        $data = $request->validate([
            'serial_number' => 'nullable|string|max:255',
            'hostname' => 'required|string|max:255',
            'os' => 'nullable|string|max:255',
            'free_ram_mb' => 'nullable|integer|min:0',
            'free_disk_gb' => 'nullable|integer|min:0',
            'ip_address' => 'nullable|ip',
            'username' => 'nullable|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'mac_address' => 'nullable|string|max:255',
            'cpu_name' => 'nullable|string|max:255',
            'total_ram_mb' => 'nullable|integer|min:0',
            'total_disk_gb' => 'nullable|integer|min:0',
            'report_type' => 'nullable|in:scheduled,manual',
        ]);

        // البحث عن الجهاز المسجل في نظام الأصول
        $device = null;

        if (!empty($data['serial_number'])) {
            $device = Device::where(
                'serial_number',
                $data['serial_number']
            )->first();
        }

        // حفظ تقرير جديد مع الاحتفاظ بالتقارير السابقة
        $report = DeviceReport::create([
            ...$data,
            'device_id' => $device?->id,
            'report_type' => $data['report_type'] ?? 'scheduled',
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Report saved successfully',
            'report_id' => $report->id,
            'device_id' => $device?->id,
            'device_matched' => (bool) $device,
        ], 201);
    }
}
