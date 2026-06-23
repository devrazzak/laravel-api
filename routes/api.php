<?php

use App\Http\Controllers\studentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function (Request $request) {
    return response()->json(['message' => 'Test route is working!']);
});

Route::get('/students', [studentController::class, 'list']);
Route::post('/students', [studentController::class, 'AddStudent']);
Route::put('/students', [studentController::class, 'updateStudent']);
Route::delete('/students', [studentController::class, 'deleteStudent']);
