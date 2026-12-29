<?php 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::post('/reports', function (Request $request) {
    $token = config('services.agent.token');
    abort_unless($token && hash_equals($token, (string) $request->bearerToken()), 401);

    $data = $request->validate([
        'serial_number' => 'nullable|string|max:255',
        'hostname'      => 'required|string|max:255',
        'os'            => 'nullable|string|max:255',
        'free_ram_mb'   => 'nullable|integer|min:0',
        'free_disk_gb'  => 'nullable|integer|min:0',
        'ip_address'    => 'nullable|ip',
        'username'      => 'nullable|string|max:255',
    ]);

    $defaults = array_fill_keys(['serial_number', 'os', 'free_ram_mb', 'free_disk_gb', 'ip_address', 'username'], null);
    $cache = Cache::store('file');

    $cache->lock('devices-lock', 5)->block(3, function () use ($cache, $data, $defaults) {
        $devices = $cache->get('devices', []);
        $devices[$data['hostname']] = array_merge($defaults, $data, ['updated_at' => now()->timestamp]);

        // drop devices silent for more than a day
        $devices = array_filter($devices, fn ($d) => $d['updated_at'] > now()->subDay()->timestamp);

        $cache->put('devices', $devices, now()->addDay());
    });

    return response()->json(['status' => 'ok']);
});