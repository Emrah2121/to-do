<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoListController;
use App\Http\Controllers\TaskController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    

    Route::post('/logout', [AuthController::class, 'logout']);


    Route::get('/lists', [TodoListController::class, 'index']);
    Route::post('/lists', [TodoListController::class, 'store']); 


    Route::post('/lists/{id}/tasks', [TaskController::class, 'store']);
    Route::patch('/tasks/{id}', [TaskController::class, 'update']);   
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);   

    //*** istifadecinin tamamlanmamış task-ları göstermek ucun endpoint ***///
    Route::get('/tasks/not-complete', [TaskController::class, 'incomplete']);
    //*** Tapşırıq başlığı üzrə sadə axtarış ***///
    Route::get('/tasks/search', [TaskController::class, 'search']);

});
