<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    function homepage(){
        return view('Homepage');
    }
    function allTodos(){
        $tasks = Task::orderBy('deadline', 'asc')->get();
        return view('Todos', compact('tasks'));
    }
    function storeTodo(Request $request){
        $request->validate([
            'title' => 'required|string|min:3',
            'detail' => 'nullable|string|max:70',
            'deadline' => 'nullable|after_or_equal:today',
        ]);
        $task = Task::create($request->all());
        return to_route('todos')->with('msg', [
            'type' => 'success',
            'content' => 'Task added successfully'
        ]);
    }
    function editTodo($id){
        $task = Task::find($id);
        return view('Edit', compact('task'));
    }
    function updateTodo(Request $request, $id){
        $request->validate([
            'title' => 'required|string|min:3',
            'detail' => 'nullable|string|max:70',
            'deadline' => 'nullable|after_or_equal:today',
        ]);
        Task::find($id)->update($request->all());
        return to_route('todos');
    }
    function completeTodo($id){
        Task::find($id)->update([
            'status' => true,
        ]);
        return to_route('todos')->with('msg', [
            'type' => 'success',
            'content' => 'Task added successfully'
        ]);
    }
    function deleteTodo($id){
        Task::find($id)->delete();
        return back();
    }
}
