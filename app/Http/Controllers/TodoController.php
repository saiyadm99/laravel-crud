<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
  public function index()
  {
    $todos = Todo::latest()->get();

    return view('todos.index', compact('todos'));
  }

  public function create()
  {
    return view('todos.create');
  }

  public function store(Request $request)
  {
    $request->validate([
      'title' => 'required|min:3'
    ]);

    Todo::create([
      'title' => $request->title
    ]);

    session()->flash(
      'success',
      'Todo created successfully'
    );

    return redirect('/todos');
  }

  public function edit(Todo $todo)
  {
    return view('todos.edit', compact('todo'));
  }

  public function update(Request $request, Todo $todo)
  {
    $request->validate([
      'title' => 'required|min:3'
    ]);

    $todo->update([
      'title' => $request->title
    ]);

    session()->flash(
      'success',
      'Todo updated successfully'
    );

    return redirect('/todos');
  }

  public function destroy(Todo $todo)
  {
    $todo->delete();

    session()->flash(
      'success',
      'Todo deleted successfully'
    );

    return redirect('/todos');
  }
}