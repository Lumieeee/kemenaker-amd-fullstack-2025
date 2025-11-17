<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Checkup;
use App\Models\Pet;
use App\Models\Treatment;

class CheckupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $checkups = Checkup::with(['pet.owner', 'treatment'])->paginate(10);
        return view('checkups.index', compact('checkups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pets = Pet::all();
        $treatments = Treatment::all();
        return view('checkups.create', compact('pets', 'treatments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'treatment_id' => 'required|exists:treatments,id',
            'checkup_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        Checkup::create($validated);
        return redirect()->route('checkups.index')->with('success', 'Data pemeriksaan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $checkup = Checkup::with(['pet.owner', 'treatment'])->findOrFail($id);
        return view('checkups.show', compact('checkup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $checkup = Checkup::findOrFail($id);
        $pets = Pet::all();
        $treatments = Treatment::all();
        return view('checkups.edit', compact('checkup', 'pets', 'treatments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $checkup = Checkup::findOrFail($id);
        $validated = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'treatment_id' => 'required|exists:treatments,id',
            'checkup_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);
        $checkup->update($validated);
        return redirect()->route('checkups.index')->with('success', 'Data pemeriksaan berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $checkup = Checkup::findOrFail($id);
        $checkup->delete();
        return redirect()->route('checkups.index')->with('success', 'Data pemeriksaan berhasil dihapus.');
    }
}
