<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Jobs\ProcessTaskJob;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $task = Task::create([
            'name' => $request->name,
            'type' => $request->type,
            'status' => 'pending'
        ]);
        ProcessTaskJob::dispatch($task);

        return response()->json($task);
    }

    public function index()
    {
        return Task::all();
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->all());

        return $task;
    }

    public function destroy($id)
    {
        Task::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}