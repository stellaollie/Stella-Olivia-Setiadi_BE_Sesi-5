<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // ✅ READ - tampilkan semua todo
    public function index()
    {
        $todos = Todo::latest()->get();
        return view('todos.index', compact('todos'));
    }

    // ✅ CREATE - simpan todo baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'priority' => 'required|string',
            'description' => 'nullable|string',
        ]);

        Todo::create($request->all());

        return redirect()->route('todos.index')
                         ->with('success', 'To-do berhasil ditambahkan!');
    }

    // ✅ UPDATE - update todo berdasarkan id
    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'required|string',
            'priority' => 'required|string',
        ]);

        $todo->update($request->all());

        return redirect()->route('todos.index')
                         ->with('success', 'To-do berhasil diupdate!');
    }

    // ✅ DELETE - hapus todo
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return redirect()->route('todos.index')
                         ->with('success', 'To-do berhasil dihapus!');
    }
}
