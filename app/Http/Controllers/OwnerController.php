<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Owner;

class OwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data owner beserta jumlah hewan
        $owners = Owner::withCount('pets')->paginate(10);
        return view('owners.index', compact('owners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('owners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:owners,phone_number',
            'address' => 'nullable|string',
        ]);
        Owner::create($validated);
        return redirect()->route('owners.index')->with('success', 'Data pemilik berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $owner = Owner::with('pets')->findOrFail($id);
        return view('owners.show', compact('owner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $owner = Owner::findOrFail($id);
        return view('owners.edit', compact('owner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $owner = Owner::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:owners,phone_number,' . $owner->id,
            'address' => 'nullable|string',
        ]);

        // Update status verifikasi
        if ($request->has('phone_verified')) {
            $validated['phone_verified_at'] = now();
        } else {
            $validated['phone_verified_at'] = null;
        }

        $owner->update($validated);
        return redirect()->route('owners.index')->with('success', 'Data pemilik berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $owner = Owner::findOrFail($id);
        $owner->delete();
        return redirect()->route('owners.index')->with('success', 'Data pemilik berhasil dihapus.');
    }
}
