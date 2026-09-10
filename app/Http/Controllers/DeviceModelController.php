<?php

namespace App\Http\Controllers;

use App\Models\DeviceBrand;
use App\Models\DeviceModel;
use App\Models\DeviceType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class DeviceModelController extends Controller
{

    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('devices.models.index');

        $models = DeviceModel::with('deviceType')->paginate(10);

        return view('device_models.index', compact('models'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('devices.models.create');

        $deviceTypes = DeviceType::all();

        $brands = DeviceBrand::all();

        return view('device_models.create', compact('deviceTypes', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('devices.models.create');

        $validated = $request->validate([
            'brand_id' => 'required|exists:device_brands,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ], [
            'brand_id.required' => 'الطراز مطلوب',
            'name.required' => 'اسم الموديل مطلوب',
        ]);

        DeviceModel::create($validated);

        return redirect()
            ->route('device_models.index')
            ->with('success', 'تم إضافة الموديل بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $this->authorize('devices.models.show');

        $model = DeviceModel::with('brand.deviceType')->findOrFail($id);

        return view('device_models.show', compact('model'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit($id)
    // {
    //     $model = DeviceModel::findOrFail($id);

    //     $deviceTypes = DeviceType::all();
    //     $brands = DeviceBrand::all();

    //     return view('device_models.edit', compact('model', 'deviceTypes', 'brands'));
    // }

    public function edit($id)
{
    $this->authorize('devices.models.edit');

    $model = DeviceModel::with('brand.deviceType')->findOrFail($id);

    $deviceTypes = DeviceType::all();

    $brands = DeviceBrand::where(
        'device_type_id',
        $model->brand->device_type_id
    )->get();

    return view('device_models.edit', compact(
        'model',
        'deviceTypes',
        'brands'
    ));
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $this->authorize('devices.brands.edit');

    $validated = $request->validate([
        'brand_id' => 'required|exists:device_brands,id',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ],[
        'brand_id.required' => 'الطراز مطلوب',
        'name.required' => 'اسم الموديل مطلوب',
    ]);


    $model = DeviceModel::findOrFail($id);


    if (!$model->fill($validated)->isDirty()) {

        return redirect()
            ->route('device_models.index')
            ->with('info','لم يتم تعديل أي بيانات');

    }


    $model->save();


    return redirect()
        ->route('device_models.index')
        ->with('success','تم تحديث الموديل بنجاح');
}
    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{

    $this->authorize('devices.brands.delete');

    
    $model = DeviceModel::withCount('devices')->find($id);

    if (!$model) {
        return redirect()
            ->route('device_models.index')
            ->with('error', 'الموديل غير موجود');
    }

    // 🔴 منع الحذف إذا مرتبط بأجهزة
    if ($model->devices_count > 0) {
        return redirect()
            ->route('device_models.index')
            ->with('error', 'لا يمكن حذف الموديل لأنه مرتبط بأجهزة');
    }

    $model->delete();

    return redirect()
        ->route('device_models.index')
        ->with('success', 'تم حذف الموديل بنجاح');
}

public function getModelsByBrand(DeviceBrand $brand)
{
    return response()->json(
        DeviceModel::where('brand_id', $brand->id)
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ])
    );
}



}
