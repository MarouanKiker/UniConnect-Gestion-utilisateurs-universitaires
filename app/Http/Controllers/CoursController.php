<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index()
    {
        $cours = Cours::all();
        return view('cours_index', compact('cours'));
    }

    public function show($id)
    {
        $cours = Cours::findOrFail($id);
        return view('cours_show', compact('cours'));
    }

    public function create()
    {
        return view('cours_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
        ]);

        Cours::create($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Course created successfully.');
    }

    public function edit($id)
    {
        $cours = Cours::findOrFail($id);
        return view('cours.edit', compact('cours'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required',
            'description' => 'required',
        ]);

        $cours = Cours::findOrFail($id);
        $cours->update($request->all());

        return redirect()->route('lists_index')
            ->with('success', 'Course updated successfully');
    }

    public function destroy($id)
    {
        $cours = Cours::findOrFail($id);
        $cours->delete();

        return redirect()->route('lists_index')
            ->with('success', 'Course deleted successfully');
    }
}
