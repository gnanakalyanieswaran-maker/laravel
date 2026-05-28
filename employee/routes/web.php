<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use Symfony\Component\Routing\Annotation\Route as AnnotationRoute;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/create', function () {
//     return view('create');
// });
    
Route::get("/create",[EmployeeController::class,'create']);
Route::post("/store",[EmployeeController::class,'store']);
Route::get("/show",[EmployeeController::class,'show']);
Route::get('/edit/{id}',[EmployeeController::class,'edit']);
Route::post('/edit/{id}',[EmployeeController::class,'update']);
Route::get('/delete/{id}',[EmployeeController::class,'delete']);

