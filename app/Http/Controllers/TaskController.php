<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request, $listId)
    {
        $list = $request->user()->lists()->findOrFail($listId);

        $data = $request->validate([
            'title' => 'required|string'
        ]);

        return $list->tasks()->create($data);
    }

    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

         // basqasinin tasklarini update etmek olmasin
        if ($task->list->user_id !== $request->user()->id) {
        return response()->json([
            'error' => 'Bu əməliyyatı icra etməyə icazəniz yoxdur.'
        ], 403);
        }

        $data = $request->validate([
            'title' => 'string',
            'is_done' => 'boolean'
        ]);

        $task->update($data);
        return $task;
    }

    public function destroy(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        if ($task->list->user_id !== $request->user()->id) {
           return response()->json([
            'error' => 'Bu əməliyyatı icra etməyə icazəniz yoxdur.'
        ], 403);
        }

        $task->delete();
        return response()->json(['message' => 'Tapşırıq silindi']);
    }

    public function incomplete(Request $request)
    {
        return Task::whereHas('list', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })->where('is_done', false)->get();
    }
  public function search(Request $request)
  {
        $searchTerm = $request->input('q');

        $tasks = Task::whereHas('list', fn($query) => $query->where('user_id', $request->user()->id))
           
            ->when($searchTerm, fn($query) => $query->where('title', 'like', "%$searchTerm%"))
            ->get();

        return response()->json([
            'Axtarış sözü' => $searchTerm,
            'Tapılan tapşırıq sayı' => $tasks->count(),
            'Tapşırıqlar' => $tasks->isEmpty() ? "Heç bir tapşırıq tapılmadı" : $tasks,
        ]); 
    }

}

