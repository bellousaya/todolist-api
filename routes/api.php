<?php 
 
use App\Http\Controllers\ToDoController; 
use Illuminate\Support\Facades\Route; 
 

Route::apiResource('todos', ToDoController::class); 
Route::patch('todos/{id}/complete', [ToDoController::class, 'markAsCompleted']);
 