<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function catalog()
    {
        $equipments = Equipment::orderBy('nazev')->get();
        return view('katalog', compact('equipments'));
    }

    public function showEquipment(Equipment $equipment)
    {
        $reservations = $equipment->reservations()
            ->whereIn('stav', ['schvaleno', 'vypujceno'])
            ->where('datum_do', '>=', now()->toDateString())
            ->orderBy('datum_od')
            ->get();

        return view('detail', compact('equipment', 'reservations'));
    }

    public function create(Request $request)
    {
        $equipments = Equipment::where('stav', '!=', 'v_servisu')->orderBy('nazev')->get();
        $selectedEquipmentId = $request->query('equipment_id');
        $myReservations = Auth::user()->reservations()->with('equipment')->latest()->get();

        return view('rezervace', compact('equipments', 'selectedEquipmentId', 'myReservations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'datum_od'     => 'required|date|after_or_equal:today',
            'datum_do'     => 'required|date|after_or_equal:datum_od',
            'ucel'         => 'required|string|max:500',
        ], [
            'datum_od.after_or_equal' => 'Datum začátku zápůjčky nesmí být v minulosti.',
            'datum_do.after_or_equal' => 'Datum vrácení musí být stejné nebo pozdější než datum vypůjčení.',
        ]);

        $equipment = Equipment::findOrFail($validated['equipment_id']);
        if ($equipment->stav === 'v_servisu') {
            return back()->withInput()->withErrors(['equipment_id' => 'Toto zařízení je aktuálně v servisu a nelze jej rezervovat.']);
        }

        $hasCollision = Reservation::where('equipment_id', $validated['equipment_id'])
            ->whereIn('stav', ['schvaleno', 'vypujceno'])
            ->where(function ($query) use ($validated) {
                $query->where('datum_od', '<=', $validated['datum_do'])
                      ->where('datum_do', '>=', $validated['datum_od']);
            })
            ->exists();

        if ($hasCollision) {
            return back()
                ->withInput()
                ->withErrors(['datum_od' => 'Zvolené zařízení je v tomto termínu již rezervované nebo vypůjčené. Vyberte jiný termín.']);
        }

        Reservation::create([
            'user_id'      => Auth::id(),
            'equipment_id' => $validated['equipment_id'],
            'datum_od'     => $validated['datum_od'],
            'datum_do'     => $validated['datum_do'],
            'ucel'         => $validated['ucel'],
            'stav'         => 'ceka_na_schvaleni',
        ]);

        return redirect()->route('rezervace.create')->with('success', 'Žádost o rezervaci byla úspěšně odeslána a čeká na schválení správcem.');
    }

    public function approve(Reservation $reservation)
    {
        $hasCollision = Reservation::where('equipment_id', $reservation->equipment_id)
            ->where('id', '!=', $reservation->id)
            ->whereIn('stav', ['schvaleno', 'vypujceno'])
            ->where('datum_od', '<=', $reservation->datum_do)
            ->where('datum_do', '>=', $reservation->datum_od)
            ->exists();

        if ($hasCollision) {
            return back()->with('error', 'Rezervaci nelze schválit – v mezidobí byla pro tento termín schválena jiná žádost.');
        }

        $reservation->update(['stav' => 'schvaleno']);

        return back()->with('success', 'Rezervace byla schválena.');
    }

    public function reject(Request $request, Reservation $reservation)
    {
        $reservation->update([
            'stav'     => 'zamitnuto',
            'poznamka' => $request->input('poznamka', 'Zamítnuto správcem IT.'),
        ]);

        return back()->with('success', 'Rezervace byla zamítnuta.');
    }
}