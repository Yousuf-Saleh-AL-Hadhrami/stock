<?php

namespace App\Http\Controllers;

use App\Models\DeviceBrand;
use App\Models\DeviceModel;
use App\Models\DeviceType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class DeviceBrandController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    
    public function index()
{
    $this->authorize('devices.brands.index');

    $brands = DeviceBrand::with(['deviceType'])->paginate(10);

    return view('device_brands.index', compact('brands'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('devices.brands.create');

         $deviceTypes = DeviceType::all();
        return view('device_brands.create', compact('deviceTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('devices.brands.create');

        $validated = $request->validate([
            'device_type_id' => 'required|exists:device_types,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ], [
            'device_type_id.required' => 'نوع الجهاز مطلوب',
            'name.required' => 'إسم الطراز مطلوب',
            'name.unique' => 'إسم الطراز مستخدم بالفعل',
        ]);

        DeviceBrand::create($validated);

        return redirect()
            ->route('device_brands.index')
            ->with('success', 'تم إضافة الطراز بنجاح');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $this->authorize('devices.brands.edit');

        $deviceBrand = DeviceBrand::with('deviceType')->findOrFail($id);
        $deviceTypes = DeviceType::all();

        return view('device_brands.edit', compact('deviceBrand', 'deviceTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $this->authorize('devices.brands.edit');

    $validated = $request->validate([
        'device_type_id' => 'required|exists:device_types,id',
        'name' => 'required|string|max:255|unique:device_brands,name,' . $id,
        'description' => 'nullable|string',
    ], [
        'device_type_id.required' => 'نوع الجهاز مطلوب',
        'name.required' => 'إسم الطراز مطلوب',
        'name.unique' => 'إسم الطراز مستخدم بالفعل',
    ]);


    $brand = DeviceBrand::findOrFail($id);

    $brand->fill($validated);


    if (!$brand->isDirty()) {
        return redirect()
            ->route('device_brands.index')
            ->with('info', 'لم يتم تعديل أي بيانات.');
    }


    $brand->save();


    return redirect()
        ->route('device_brands.index')
        ->with('success', 'تم تحديث الطراز بنجاح');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->authorize('devices.brands.delete');

        $brand = DeviceBrand::withCount('models')->find($id);

        if (!$brand) {
            return redirect()
                ->route('device_brands.index')
                ->with('error', 'الطراز غير موجود');
        }

        // منع الحذف إذا مرتبط بموديلات
        if ($brand->models_count > 0) {
            return redirect()
                ->route('device_brands.index')
                ->with('error', 'لا يمكن حذف الطراز لأنه مرتبط بموديلات');
        }

        $brand->delete();

        return redirect()
            ->route('device_brands.index')
            ->with('success', 'تم حذف الطراز بنجاح');
    }


public function getModelsByBrand($brandId)
{
    
    $models = DeviceModel::where('brand_id', $brandId)->get();

    return response()->json($models);
}

 public function getBrandsByDeviceType(DeviceType $deviceType)
    {
        $brands = DeviceBrand::query()
            ->where('device_type_id', $deviceType->id)
            ->orderBy('name')
            ->get([
                'id',
                'name',
            ]);

        return response()->json($brands);
    }



}