<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\TodoListRequest;

class TodoListController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->lists()->with('tasks')->get();
    }

    public function store(TodoListRequest $request)
{
    $data = $request->validated();

    $list = $request->user()->lists()->create($data);

    return response()->json([
        'message' => 'Yeni siyahı uğurla yaradıldı',
        'list' => $list
    ], 201);
}

}
