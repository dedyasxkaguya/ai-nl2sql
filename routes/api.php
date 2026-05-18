<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatGroupController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('students', StudentController::class);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('passed', [StudentController::class, 'getPassedStudents']);
    Route::get('notpassed', [StudentController::class, 'getNotPassedStudents']);
    Route::post('requestTitle', [ChatGroupController::class, 'requestTitle']);
    Route::post('processQuery', [StudentController::class, 'processedQuery']);
    Route::post('check', [AuthController::class, 'check']);
    Route::post('logout', [AuthController::class, 'logout']);
    
    Route::post('addchat/{chatgroup}', [ChatController::class, 'store']);

    Route::resource('/groupchat', ChatGroupController::class);
    Route::resource('chat', ChatController::class);
});

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
