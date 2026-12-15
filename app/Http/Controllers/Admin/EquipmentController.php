<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Reservation;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['user', 'equipment'])
            ->orderByRaw("FIELD(stav, 'ceka_na_schvaleni', 'schvaleno', 'vypujceno', 'vraceno', 'zamitnuto')")
            ->latest()
            ->get();

        $equipments = Equipment::orderBy('nazev')->get();

        return view('admin', compact('reservations', 'equipments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nazev'            => 'required|string|max:255',
            'inventarni_cislo' => 'required|string|max:100|unique:equipments,inventarni_cislo',
            'kategorie'        => 'required|string|max:100',
            'stav'             => 'required|in:dostupne,vypujceno,v_servisu',
            'umisteni'         => 'required|string|max:255',
            'popis'            => 'nullable|string',
        ], [
            'inventarni_cislo.unique' => 'Toto inventární číslo už v evidenci existuje.',
        ]);

        Equipment::create($validated);

        return redirect()->route('admin.index')->with('success', 'Nové zařízení bylo úspěšně přidáno do evidence.');
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'nazev'            => 'required|string|max:255',
            'inventarni_cislo' => 'required|string|max:100|unique:equipments,inventarni_cislo,' . $equipment->id,
            'kategorie'        => 'required|string|max:100',
            'stav'             => 'required|in:dostupne,vypujceno,v_servisu',
            'umisteni'         => 'required|string|max:255',
            'popis'            => 'nullable|string',
        ]);

        $equipment->update($validated);

        return redirect()->route('admin.index')->with('success', 'Údaje o zařízení byly aktualizovány.');
    }
}