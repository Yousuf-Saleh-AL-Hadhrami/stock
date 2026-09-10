<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceBrand;
use App\Models\DeviceModel;
use App\Models\DeviceMovement;
use App\Models\DeviceType;
use App\Models\Warehouse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeviceController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */


public function index(Request $request)
{
    $this->authorize('devices.index');

    $query = Device::with([
        'model.brand.deviceType',
        'latestMovement.toWarehouse',
    ]);


    /*
    |--------------------------------------------------------------------------
    | Filter by Device Type
    |--------------------------------------------------------------------------
    */

    if ($request->filled('device_type_id')) {

        $query->whereHas('model.brand', function ($q) use ($request) {

            $q->where(
                'device_type_id',
                $request->device_type_id
            );

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Filter by Device Brand
    |--------------------------------------------------------------------------
    */

    if ($request->filled('device_brand_id')) {

        $query->whereHas('model', function ($q) use ($request) {

            $q->where(
                'brand_id',
                $request->device_brand_id
            );

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Filter by Device Model
    |--------------------------------------------------------------------------
    */

    if ($request->filled('device_model_id')) {

        $query->where(
            'device_model_id',
            $request->device_model_id
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Filter by Serial Number
    |--------------------------------------------------------------------------
    */

    if ($request->filled('serial')) {

        $query->where(
            'serial_number',
            'like',
            '%' . $request->serial . '%'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Get Devices
    |--------------------------------------------------------------------------
    */

    $devices = $query
        ->latest()
        ->paginate(20)
        ->withQueryString();


    /*
    |--------------------------------------------------------------------------
    | Device Types
    |--------------------------------------------------------------------------
    */

    $deviceTypes = DeviceType::orderBy('name')->get();


    /*
    |--------------------------------------------------------------------------
    | Warehouses
    |--------------------------------------------------------------------------
    */

    $warehouses = Warehouse::where('active', true)
        ->orderBy('name')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | Return View
    |--------------------------------------------------------------------------
    */

    return view(
        'devices.index',
        compact(
            'devices',
            'deviceTypes',
            'warehouses'
        )
    );
}



    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $this->authorize('devices.create');

    $deviceTypes = DeviceType::all();

    return view('devices.create', compact('deviceTypes'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    $this->authorize('devices.create');


        $validated = $request->validate([
            'device_model_id' => 'required|exists:device_models,id',
            'serial_number'   => 'nullable|string|unique:devices,serial_number',
            'status'          => 'required|string',
            'notes'           => 'nullable|string',
        ]);

        Device::create($validated);

        return redirect()
            ->route('devices.index')
            ->with('success', 'تم إضافة الجهاز بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

      $this->authorize('devices.show');

        $device = Device::with(['model', 'assignments.warehouse'])
            ->findOrFail($id);

        return view('devices.show', compact('device'));
    }

public function timeline($id)
{

    $this->authorize('devices.timeline');

    $device = Device::with([
        'model.brand.deviceType',
        'movements' => function ($q) {
            $q->with([
                'fromWarehouse',
                'toWarehouse',
            ])
            ->latest('moved_at');
        },
    ])->findOrFail($id);

    return view(
        'devices.timeline',
        compact('device')
    );
}


public function move(Request $request)
{
    $this->authorize('devices.move');
    
    $validated = $request->validate([
        'device_id' => 'required|exists:devices,id',

        'movement_type' => 'required|in:store_in,store_out,transfer,install,remove',

        'warehouse_id' => 'nullable|exists:warehouses,id',

        'host_serial_number' => 'nullable|string|max:255',

        'notes' => 'nullable|string',
    ]);


    $device = Device::findOrFail(
        $validated['device_id']
    );


    /*
    |--------------------------------------------------------------------------
    | Validation حسب نوع الحركة
    |--------------------------------------------------------------------------
    */

    if (
        in_array(
            $validated['movement_type'],
            ['store_in', 'store_out', 'transfer']
        )
        &&
        empty($validated['warehouse_id'])
    ) {

        return back()
            ->withErrors([
                'warehouse_id' => 'يجب اختيار المخزن.'
            ])
            ->withInput();

    }


    if (
        in_array(
            $validated['movement_type'],
            ['install', 'remove']
        )
        &&
        empty($validated['host_serial_number'])
    ) {

        return back()
            ->withErrors([
                'host_serial_number' =>
                    'يجب إدخال Serial الجهاز المضيف.'
            ])
            ->withInput();

    }


    DB::transaction(function () use (
        $validated,
        $device
    ) {

        /*
        |--------------------------------------------------------------------------
        | آخر حركة للجهاز
        |--------------------------------------------------------------------------
        */

        $lastMovement =
            $device->movements()
                ->latest('moved_at')
                ->first();


        $fromWarehouseId =
            $lastMovement?->to_warehouse_id;


        /*
        |--------------------------------------------------------------------------
        | إنشاء الحركة
        |--------------------------------------------------------------------------
        */

        DeviceMovement::create([

            'device_id' =>
                $device->id,

            'movement_type' =>
                $validated['movement_type'],

            'from_warehouse_id' =>
                $fromWarehouseId,

            'to_warehouse_id' =>
                in_array(
                    $validated['movement_type'],
                    ['store_in', 'transfer']
                )
                    ? $validated['warehouse_id']
                    : null,

            'host_serial_number' =>
                $validated['host_serial_number'] ?? null,

            'notes' =>
                $validated['notes'] ?? null,

            'moved_at' =>
                now(),

        ]);

    });


    return redirect()
        ->route('devices.index')
        ->with(
            'success',
            'تم تسجيل حركة الجهاز بنجاح'
        );
}


    /**
     * Show the form for editing the specified resource.
     */
//     public function edit($id)
// {
//     $device = Device::with('model.brand.deviceType')->findOrFail($id);

//     $deviceTypes = DeviceType::all();

//     $brands = DeviceBrand::where('device_type_id', $device->model->brand->device_type_id ?? null)->get();

//     $models = DeviceModel::where('brand_id', $device->model->brand_id)->get();

//     return view('devices.edit', compact('device', 'deviceTypes', 'brands', 'models'));
// }

public function edit($id)
{

    $this->authorize('devices.edit');

    $device = Device::with('model.brand.deviceType')->findOrFail($id);

    $deviceTypes = DeviceType::all();

    $brands = DeviceBrand::where(
        'device_type_id',
        $device->model->brand->device_type_id
    )->get();

    $models = DeviceModel::where(
        'brand_id',
        $device->model->brand_id
    )->get();

    return view('devices.edit', compact(
        'device',
        'deviceTypes',
        'brands',
        'models'
    ));
}
    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, $id)
    // {
    //     $device = Device::findOrFail($id);

    //     $validated = $request->validate([
    //         'device_model_id' => 'required|exists:device_models,id',
    //         'serial_number'   => 'nullable|string|unique:devices,serial_number,' . $id,
    //         'status'          => 'required|string',
    //         'notes'           => 'nullable|string',
    //     ]);

    //     $device->update($validated);

    //     return redirect()
    //         ->route('devices.index')
    //         ->with('success', 'تم تحديث الجهاز بنجاح');
    // }

    public function update(Request $request, $id)
{

    $this->authorize('devices.edit');

    $device = Device::findOrFail($id);

    $validated = $request->validate([
        'device_model_id' => 'required|exists:device_models,id',
        'serial_number'   => 'nullable|string|unique:devices,serial_number,' . $device->id,
        'status'          => 'required|string',
        'notes'           => 'nullable|string',
    ]);

    $device->fill($validated);

    if (! $device->isDirty()) {
        return redirect()
            ->route('devices.index')
            ->with('info', 'لم يتم تعديل أي بيانات.');
    }

    $device->save();

    return redirect()
        ->route('devices.index')
        ->with('success', 'تم تحديث الجهاز بنجاح');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $this->authorize('devices.destroy');

    $device = Device::find($id);

    if (!$device) {
        return redirect()
            ->route('devices.index')
            ->with('error', 'الجهاز غير موجود');
    }

    // منع حذف الجهاز إذا كان مرتبط بحركات/تخصيصات
    if ($device->assignments()->count() > 0) {
        return redirect()
            ->route('devices.index')
            ->with('error', 'لا يمكن حذف الجهاز لأنه مرتبط بسجلات مخازن');
    }

    try {
        $device->delete();

        return redirect()
            ->route('devices.index')
            ->with('success', 'تم حذف الجهاز بنجاح');

    } catch (\Exception $e) {
        return redirect()
            ->route('devices.index')
            ->with('error', 'حدث خطأ أثناء حذف الجهاز');
    }
}
}