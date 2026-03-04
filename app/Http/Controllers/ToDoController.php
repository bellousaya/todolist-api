<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class ToDoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
    $todos = Todo::all(); 
 
    return response()->json([ 
        'data'    => $todos, 
        'message' => 'To Do tasks retrieved successfully', 
        'count'   => $todos->count(), 
    ], 200); 
} 

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
    $validated = $request->validate([ 
        'title' => 'required|string|max:191',
        'description' => 'nullable|string', 
        'completed' => 'sometimes|boolean', 
        'priority' => 'required|in:low,medium,high'
    ]); 
 
    $todos = Todo::create($validated); 
 
    return response()->json([ 
        'data'    => $todos, 
        'message' => 'To Do task created successfully', 
    ], 201); 
} 

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    { 
    $todos = Todo::find($id); 
 
    if (!$todos) { 
        return response()->json([ 
            'message' => 'To Do task not found', 
        ], 404); 
    } 
 
    return response()->json([ 
        'data'    => $todos, 
        'message' => 'To Do task retrieved successfully', 
    ], 200); 
} 

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
     $todos = Todo::find($id); 
 
    if (!$todos) { 
        return response()->json([ 
            'message' => 'To Do task not found', 
        ], 404); 
    } 
 
    $validated = $request->validate([ 
        'title'     => 'sometimes|string|max:191', 
        'description'    => 'sometimes|string', 
        'completed'    => 'sometimes|boolean', 
        'priority' => 'sometimes|in:low,medium,high', 
    ]); 
 
    $todos->update($validated); 
 
    return response()->json([ 
        'data'    => $todos, 
        'message' => 'To Do Task updated successfully', 
    ], 200); 
} 
    /**
     * Update the completed field.
     */
    public function markAsCompleted(string $id)
    {
        $todos = Todo :: find($id);
        if (!$todos) { 
            return response()->json([ 
                'message' => 'To Do Taak not found', 
            ], 404); 
        } 
        $todos->update(['completed' => 1]);

        return response()->json([ 
        'data'    => $todos, 
        'message' => 'To Do Task completed successfully', 
        ], 200); 

    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    
    {
       $todos = Todo::find($id); 
 
        if (!$todos) { 
            return response()->json([ 
                'message' => 'To Do Taak not found', 
            ], 404); 
        } 
    
        $todos->delete(); 
    
        return response()->json([ 
            'message' => 'To Do Task deleted successfully', 
        ], 204); 
    } 
}
