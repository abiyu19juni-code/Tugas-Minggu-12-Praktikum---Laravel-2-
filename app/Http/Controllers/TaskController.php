<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = $request->user()->tasks()->latest('id')->get();

        return view('index', compact('tasks'));
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $request->user()->tasks()->create($request->validated());

        return to_route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Request $request, string $id): View
    {
        $task = $request->user()->tasks()->findOrFail($id);

        return view('edit', compact('task'));
    }

    public function update(TaskRequest $request, string $id): RedirectResponse
    {
        $task = $request->user()->tasks()->findOrFail($id);
        $task->update($request->validated());

        return to_route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function delete(Request $request, string $id): RedirectResponse
    {
        $task = $request->user()->tasks()->findOrFail($id);
        $task->delete();

        return to_route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
