<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
 Status Code :

 - 200 OK
 - 201 Created تم إنشاء شي جديد
 - 202 Accepted تم قبول الطلب
 - 204 No Content تم تنفيذ الطلب لكن لا يوجد بيانات مرسله في الإستجابه

*/


Route::get('/users',function(){

     return response()->json(['name' => 'Yousuf AL Hadhrami', 'application' => 'Stock Management']);

});