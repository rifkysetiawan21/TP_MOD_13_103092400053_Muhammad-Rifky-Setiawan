<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = auth()->user()->tasks()->get();

        return view('index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        auth()->user()->tasks()->create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => 'pending'
        ]);

        return redirect('/')->with('success', 'Task berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        return view('edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed'
        ]);

        $task = auth()->user()->tasks()->findOrFail($id);

        $task->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect('/')->with('success', 'Task berhasil diperbarui!');
    }

    public function delete($id)
    {
        $task = auth()->user()->tasks()->findOrFail($id);

        $task->delete();

        return redirect('/')->with('success', 'Task berhasil dihapus!');
    }
}