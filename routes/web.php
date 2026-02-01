<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'homepage'])->name('home');
Route::get('/todos', [TodoController::class, 'allTodos'])->name('todos');
Route::post('/store', [TodoController::class, 'storeTodo'])->name('store');
Route::get('/edit/{id}', [TodoController::class, 'editTodo'])->name('edit');
Route::post('/update/{id}', [TodoController::class, 'updateTodo'])->name('update');
Route::get('/complete/{id}', [TodoController::class, 'completeTodo'])->name('complete');
Route::get('/delete/{id}', [TodoController::class, 'deleteTodo'])->name('delete');
