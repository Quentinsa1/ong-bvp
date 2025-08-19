<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Realisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RealisationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $realisations = Realisation::latest()->get();
        return view('admin.realisations.index', compact('realisations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.realisations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        // Upload image
        $imagePath = $request->file('image')->store('realisations', 'public');

        Realisation::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'image' => $imagePath,
            'type' => $request->type,
            'date' => $request->date,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('admin.realisations.index')
                         ->with('success', 'Realisation created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Realisation $realisation)
    {
        return view('admin.realisations.show', compact('realisation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Realisation $realisation)
    {
        return view('admin.realisations.edit', compact('realisation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Realisation $realisation)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('realisations', 'public');
        } else {
            $data['image'] = $realisation->image;
        }

        $realisation->update([
            'titre' => $data['titre'],
            'description' => $data['description'],
            'image' => $data['image'],
            'type' => $data['type'],
            'date' => $data['date'],
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('admin.realisations.index')
                         ->with('success', 'Realisation updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Realisation $realisation)
    {
        $realisation->delete();
        return redirect()->route('admin.realisations.index')
                         ->with('success', 'Realisation deleted successfully!');
    }
}
