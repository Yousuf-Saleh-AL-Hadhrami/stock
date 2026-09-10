<?php

namespace App\Http\Controllers;

use App\Models\WareHouse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class WareHouseController extends Controller
{
        use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

      $this->authorize('warehouses.index');

        $warehouses = WareHouse::paginate(10);

        return view('warehouses.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    $this->authorize('warehouses.create');

        return view('warehouses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $this->authorize('warehouses.create');

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:warehouses,name',
            'description' => 'nullable|string',
        ], 
        [
            'name.required' => 'حقل إسم المستودع مطلوب.',
            'name.string' => 'حقل إسم المستودع يجب أن يكون نصًا.',
            'name.max' => 'حقل إسم المستودع لا يمكن أن يتجاوز 255 حرفًا.',
            'name.unique' => 'إسم المستودع مُستخدم مسبقًا.',
            'description.string' => 'حقل الوصف يجب أن يكون نصًا.',
        ]);

        $warehouse = WareHouse::create($validated);

        return redirect()->route('warehouses.index')->with('success', 'تم إضافة المستودع بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $this->authorize('warehouses.show');

        $warehouse = WareHouse::findOrFail($id);

        return view('warehouses.show', compact('warehouse'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $this->authorize('warehouses.edit');
        $warehouse = WareHouse::findOrFail($id);

        return view('warehouses.edit', compact('warehouse'));
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, string $id)
{
    $this->authorize('warehouses.edit');

    $warehouse = WareHouse::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:warehouses,name,' . $id . ',id',
        'description' => 'nullable|string',
    ], [
        'name.required' => 'حقل إسم المستودع مطلوب.',
        'name.string' => 'حقل إسم المستودع يجب أن يكون نصًا.',
        'name.max' => 'حقل إسم المستودع لا يمكن أن يتجاوز 255 حرفًا.',
        'name.unique' => 'إسم المستودع مُستخدم مسبقًا.',
        'description.string' => 'حقل الوصف يجب أن يكون نصًا.',
    ]);


    $warehouse->fill($validated);

    if (!$warehouse->isDirty()) {
        return redirect()
            ->route('warehouses.index')
            ->with('info', 'لم يتم تعديل أي بيانات.');
    }


    $warehouse->save();

    return redirect()
        ->route('warehouses.index')
        ->with('success', 'تم تحديث المستودع بنجاح.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
 {
        $this->authorize('warehouses.delete');


        $warehouse = WareHouse::findOrFail($id);
        $warehouse->delete();

        return redirect()->route('warehouses.index')->with('success', 'تم حذف المستودع بنجاح.');
    }
}
