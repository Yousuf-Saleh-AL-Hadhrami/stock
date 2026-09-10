<?php

namespace App\Http\Controllers;

use App\Models\DeviceType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class DeviceTypeController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('devices.types.index');

        $types = DeviceType::paginate(10);

        return view('device_types.index', compact('types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('devices.types.create');

        return view('device_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('devices.types.create');

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:device_types,name',
            'description' => 'nullable|string',
        ], 
        [
            'name.required' => 'حقل النوع مطلوب.',
            'name.string' => 'حقل النوع يجب أن يكون نصًا.',
            'name.max' => 'حقل النوع لا يمكن أن يتجاوز 255 حرفًا.',
            'description.string' => 'حقل الوصف يجب أن يكون نصًا.',
        ]);

        $type = DeviceType::create($validated);

        $validated['created_at'] = now();

        return redirect()->route('device_types.index')->with('success', 'تم إضافة نوع الجهاز بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $this->authorize('devices.types.show');

        $deviceType = DeviceType::findOrFail($id);

        return view('device_types.show', compact('deviceType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $this->authorize('devices.types.edit');

    $deviceType = DeviceType::findOrFail($id);
    return view('device_types.edit', compact('deviceType'));
}

public function update(Request $request, $id)
{
    $this->authorize('devices.types.edit');
    
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:device_types,name,' . $id . ',id',
        'description' => 'nullable|string',
    ], [
        'name.required' => 'حقل النوع مطلوب.',
        'name.string' => 'حقل النوع يجب أن يكون نصًا.',
        'name.max' => 'حقل النوع لا يمكن أن يتجاوز 255 حرفًا.',
        'name.unique' => 'هذا النوع موجود بالفعل.',
        'description.string' => 'حقل الوصف يجب أن يكون نصًا.',
    ]);


    $deviceType = DeviceType::findOrFail($id);

    $deviceType->fill($validated);


    if (!$deviceType->isDirty()) {
        return redirect()
            ->route('device_types.index')
            ->with('info', 'لم يتم تعديل أي بيانات.');
    }


    $deviceType->save();


    return redirect()
        ->route('device_types.index')
        ->with('success', 'تم تحديث نوع الجهاز بنجاح.');
}

    /**
     * Remove the specified resource from storage.
     */
  public function destroy($id)
{
    $this->authorize('devices.types.delete');

    $deviceType = DeviceType::findOrFail($id);

    try {
        $deviceType->delete();
        return redirect()->route('device_types.index')->with('success', 'تم الحذف بنجاح.');
    } catch (\Exception $e) {
        return back()->with('error', 'حدث خطأ أثناء الحذف.');
    }
}

}
