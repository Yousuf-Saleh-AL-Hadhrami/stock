<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DeviceType;
use App\Models\EmployeeDeviceOrder;
use App\Models\Section;
use Illuminate\Http\Request;

class EmployeeDeviceOrderController extends Controller
{
    public function index()
    {
        $orders = EmployeeDeviceOrder::latest()->paginate(15);

        return view('device_orders.index', compact('orders'));
    }

    public function create()
    {
        $departments = Department::all();
        $sections = Section::all();
        $devicesTypes = DeviceType::all();

        return view('device_orders.create', compact(
            'departments',
            'sections',
            'devicesTypes'
        ));
    }


    public function show($id)
    {
        $order = EmployeeDeviceOrder::findOrFail($id);
        return view('device_orders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = EmployeeDeviceOrder::findOrFail($id);

        $departments = Department::all();
        $sections = Section::all();
        $devicesTypes = DeviceType::all();

        return view('device_orders.edit', compact(
            'order',
            'departments',
            'sections',
            'devicesTypes'
        ));
    }

    public function update(Request $request, $id)
    {
        $order = EmployeeDeviceOrder::findOrFail($id);

        $order->update($request->all());

        return redirect()
            ->route('employee-device-orders.index')
            ->with('success', 'تم التعديل بنجاح');
    }

    public function destroy($id)
    {
        EmployeeDeviceOrder::destroy($id);

        return back()->with('success', 'تم الحذف');
    }
}