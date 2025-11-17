<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Owner;
use App\Models\Pet;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('owner')->get();
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $owners = Owner::whereNotNull('phone_verified_at')->get();
        return view('pets.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pet_data' => 'required|string',
            'owner_id' => 'required|exists:owners,id',
        ]);

        // Hilangkan spasi berlebih
        $input = preg_replace('/\s+/', ' ', trim($request->pet_data));
        $parts = explode(' ', $input, 4);

        if (count($parts) < 4) {
            return back()->withErrors(['pet_data' => 'Format input tidak sesuai.'])->withInput();
        }

        // Nama & jenis UPPERCASE
        $name = strtoupper($parts[0]);
        $type = strtoupper($parts[1]);

        // Usia: ambil angka saja
        preg_match('/(\d+)/', $parts[2], $ageMatch);
        $age = isset($ageMatch[1]) ? (int)$ageMatch[1] : null;

        // Berat: ambil angka desimal
        preg_match('/([\d\.,]+)/', $parts[3], $weightMatch);
        $weight = isset($weightMatch[1]) ? floatval(str_replace(',', '.', $weightMatch[1])) : null;

        if (!$age || !$weight) {
            return back()->withErrors(['pet_data' => 'Usia atau berat tidak valid.'])->withInput();
        }

        // Validasi nama & jenis unik per owner
        $exists = Pet::where('owner_id', $request->owner_id)
            ->where('name', $name)
            ->where('type', $type)
            ->exists();
        if ($exists) {
            return back()->withErrors(['pet_data' => 'Hewan dengan nama dan jenis yang sama sudah terdaftar untuk pemilik ini.'])->withInput();
        }

        // Generate kode hewan unik
        $now = now();
        $hhmm = $now->format('Hi'); // Jam dan menit, misal 1030

        $ownerIdPadded = str_pad($request->owner_id, 4, '0', STR_PAD_LEFT);

        // Nomor urut hewan untuk owner ini
        $petCount = Pet::where('owner_id', $request->owner_id)->count() + 1;
        $petOrder = str_pad($petCount, 4, '0', STR_PAD_LEFT);

        $petCode = $hhmm . $ownerIdPadded . $petOrder;

        // Pastikan kode unik
        while (Pet::where('code', $petCode)->exists()) {
            $petCount++;
            $petOrder = str_pad($petCount, 4, '0', STR_PAD_LEFT);
            $petCode = $hhmm . $ownerIdPadded . $petOrder;
        }

        Pet::create([
            'name' => $name,
            'type' => $type,
            'age' => $age,
            'weight' => $weight,
            'owner_id' => $request->owner_id,
            'code' => $petCode,
            // Tambahkan field lain sesuai kebutuhan
        ]);

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil disimpan.');
    }

    public function show(string $id)
    {
        $pet = Pet::with('owner')->findOrFail($id);
        return view('pets.show', compact('pet'));
    }

    public function edit(string $id)
    {
        $pet = Pet::findOrFail($id);
        $owners = Owner::whereNotNull('phone_verified_at')->get();
        return view('pets.edit', compact('pet', 'owners'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'pet_data' => 'required|string',
            'owner_id' => 'required|exists:owners,id',
        ]);

        $input = preg_replace('/\s+/', ' ', trim($request->pet_data));
        $parts = explode(' ', $input, 4);

        if (count($parts) < 4) {
            return back()->withErrors(['pet_data' => 'Format input tidak sesuai.'])->withInput();
        }

        $name = strtoupper($parts[0]);
        $type = strtoupper($parts[1]);
        preg_match('/(\d+)/', $parts[2], $ageMatch);
        $age = isset($ageMatch[1]) ? (int)$ageMatch[1] : null;
        preg_match('/([\d\.,]+)/', $parts[3], $weightMatch);
        $weight = isset($weightMatch[1]) ? floatval(str_replace(',', '.', $weightMatch[1])) : null;

        if (!$age || !$weight) {
            return back()->withErrors(['pet_data' => 'Usia atau berat tidak valid.'])->withInput();
        }

        $pet = Pet::findOrFail($id);

        // Validasi nama & jenis unik per owner (kecuali data sendiri)
        $exists = Pet::where('owner_id', $request->owner_id)
            ->where('name', $name)
            ->where('type', $type)
            ->where('id', '!=', $id)
            ->exists();
        if ($exists) {
            return back()->withErrors(['pet_data' => 'Hewan dengan nama dan jenis yang sama sudah terdaftar untuk pemilik ini.'])->withInput();
        }

        $pet->update([
            'name' => $name,
            'type' => $type,
            'age' => $age,
            'weight' => $weight,
            'owner_id' => $request->owner_id,
        ]);

        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil diupdate.');
    }

    public function destroy(string $id)
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();
        return redirect()->route('pets.index')->with('success', 'Data hewan berhasil dihapus.');
    }
}
