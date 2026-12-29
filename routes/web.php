<?php

use App\Http\Controllers\CustodyFormController;
use App\Http\Controllers\CustodyReturnFormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceBrandController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\DeviceModelController;
use App\Http\Controllers\DeviceOrderController;
use App\Http\Controllers\DeviceReturnFormController;
use App\Http\Controllers\DeviceTypeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WareHouseController;
use App\Models\DeviceReport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Authenticated
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | Users / Roles
    |--------------------------------------------------------------------------
    */

    Route::resource('users', UserController::class);

    Route::get(
        'roles/assign-role',
        [RoleController::class, 'assignRole']
    )->name('roles.assign_role');

    Route::post(
        'roles/assign-role',
        [RoleController::class, 'assignRoleToUsers']
    )->name('assign_role_to_users');

    Route::delete(
        'roles/{role}/users/{user}',
        [RoleController::class, 'removeUser']
    )->name('roles.remove_user');

    Route::resource('roles', RoleController::class);


    /*
    |--------------------------------------------------------------------------
    | Warehouses
    |--------------------------------------------------------------------------
    */

    Route::resource('warehouses', WareHouseController::class);


    /*
    |--------------------------------------------------------------------------
    | Device Types
    |--------------------------------------------------------------------------
    */

    Route::resource('device_types', DeviceTypeController::class);

    /*
    | جلب الشركات حسب نوع الجهاز
    */
    Route::get(
        '/device-types/{deviceType}/brands',
        [DeviceBrandController::class, 'getBrandsByDeviceType']
    )->name('device_types.brands');


    /*
    |--------------------------------------------------------------------------
    | Device Brands
    |--------------------------------------------------------------------------
    */

    Route::resource('device_brands', DeviceBrandController::class);

    /*
    | جلب الموديلات حسب الشركة
    */
    Route::get(
        '/device-brands/{brand}/models',
        [DeviceModelController::class, 'getModelsByBrand']
    )->name('device_brands.models');


    /*
    |--------------------------------------------------------------------------
    | Device Models
    |--------------------------------------------------------------------------
    */

    Route::resource('device_models', DeviceModelController::class);


    /*
    |--------------------------------------------------------------------------
    | Devices
    |--------------------------------------------------------------------------
    */

    Route::resource('devices', DeviceController::class);

    Route::get(
        'devices/{device}/timeline',
        [DeviceController::class, 'timeline']
    )->name('devices.timeline');



Route::post(
    '/devices/move',
    [DeviceController::class, 'move']
)->name('devices.move');



    /*
    |--------------------------------------------------------------------------
    | Device Orders
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/device-orders',
        [DeviceOrderController::class, 'index']
    )->name('device-orders.index');

    Route::get(
        '/device-orders/create',
        [DeviceOrderController::class, 'create']
    )->name('device-orders.create');

    Route::post(
        '/device-orders',
        [DeviceOrderController::class, 'store']
    )->name('device-orders.store');

    Route::get(
        '/device-orders/{type}/{id}',
        [DeviceOrderController::class, 'show']
    )->name('device-orders.show');

    Route::get(
        '/device-orders/{type}/{id}/edit',
        [DeviceOrderController::class, 'edit']
    )->name('device-orders.edit');

    Route::put(
        '/device-orders/{type}/{id}',
        [DeviceOrderController::class, 'update']
    )->name('device-orders.update');

    Route::delete(
        '/device-orders/{type}/{id}',
        [DeviceOrderController::class, 'destroy']
    )->name('device-orders.destroy');

    Route::get(
        '/device-orders/departments/{id}/sections',
        [DeviceOrderController::class, 'byDepartment']
    )->name('device-orders.departments.sections');

    Route::get(
        '/device-orders/{type}/{id}/issue',
        [DeviceOrderController::class, 'issue']
    )->name('device-orders.issue');


    /*
    |--------------------------------------------------------------------------
    | Custody Forms
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'custody_forms',
        CustodyFormController::class
    );

    Route::get(
        '/custody-forms/{custodyForm}/pdf',
        [CustodyFormController::class, 'pdf']
    )->name('custody_forms.pdf');

    Route::get(
        '/custody-departments/{id}/sections',
        [CustodyFormController::class, 'byDepartment']
    )->name('custody-departments.sections');

    Route::get(
        'device-orders/create-from-order/{type}/{order}',
        [DeviceOrderController::class, 'createFromOrder']
    )->name('device-orders.create_from_order');


    /*
|--------------------------------------------------------------------------
| Device Return Forms
|--------------------------------------------------------------------------
*/

Route::get(
    '/device-return-forms',
    [DeviceReturnFormController::class, 'index']
)->name('device_return_forms.index');

Route::get(
    '/device-return-forms/create',
    [DeviceReturnFormController::class, 'create']
)->name('device_return_forms.create');

Route::post(
    '/device-return-forms',
    [DeviceReturnFormController::class, 'store']
)->name('device_return_forms.store');

Route::get(
    '/device-return-forms/{deviceReturnForm}',
    [DeviceReturnFormController::class, 'show']
)->name('device_return_forms.show');

Route::get(
    '/device-return-forms/{deviceReturnForm}/edit',
    [DeviceReturnFormController::class, 'edit']
)->name('device_return_forms.edit');

Route::put(
    '/device-return-forms/{deviceReturnForm}',
    [DeviceReturnFormController::class, 'update']
)->name('device_return_forms.update');

Route::delete(
    '/device-return-forms/{deviceReturnForm}',
    [DeviceReturnFormController::class, 'destroy']
)->name('device_return_forms.destroy');


/*
|--------------------------------------------------------------------------
| Device Return - Departments / Sections
|--------------------------------------------------------------------------
*/

Route::get(
    '/device-return-forms/departments/{department}/sections',
    [DeviceReturnFormController::class, 'sectionsByDepartment']
)->name('device_return_forms.departments.sections');


/*
|--------------------------------------------------------------------------
| Device Return - Search Active Custody
|--------------------------------------------------------------------------
*/

Route::get(
    '/device-return-forms/search-active-custody',
    [DeviceReturnFormController::class, 'searchActiveCustody']
)->name('device_return_forms.search_active_custody');


Route::get(
    'device-return-forms/{deviceReturnForm}/pdf',
    [DeviceReturnFormController::class, 'pdf']
)->name('device_return_forms.pdf');


Route::get('/reports', function () {
    $reports = collect(Cache::store('file')->get('devices', []))
        ->map(fn ($d) => (object) array_merge($d, [
            'updated_at' => Carbon::createFromTimestamp($d['updated_at']),
        ]))
        ->sortByDesc('updated_at')
        ->values();

    return view('reports', compact('reports'));
});


 
});

require __DIR__ . '/auth.php';
