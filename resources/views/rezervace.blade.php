<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nová rezervace a přehled mých zápůjček') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Formulář nové rezervace -->
            <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Žádost o zapůjčení techniky</h3>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-400 text-red-700 rounded-md">
                        <p class="font-semibold mb-1">Rezervaci se nepodařilo uložit:</p>
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-400 text-green-700 rounded-md text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('rezervace.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="equipment_id" class="block text-sm font-medium text-gray-700 mb-1">Vyberte techniku</label>
                        <select name="equipment_id" id="equipment_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="">-- Zvolte zařízení ze seznamu --</option>
                            @foreach($equipments as $item)
                                <option value="{{ $item->id }}" {{ (old('equipment_id', $selectedEquipmentId) == $item->id) ? 'selected' : '' }}>
                                    {{ $item->nazev }} ({{ $item->inventarni_cislo }} – {{ $item->kategorie }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="datum_od" class="block text-sm font-medium text-gray-700 mb-1">Datum vypůjčení (od)</label>
                            <input type="date" name="datum_od" id="datum_od" value="{{ old('datum_od') }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label for="datum_do" class="block text-sm font-medium text-gray-700 mb-1">Datum vrácení (do)</label>
                            <input type="date" name="datum_do" id="datum_do" value="{{ old('datum_do') }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div>
                        <label for="ucel" class="block text-sm font-medium text-gray-700 mb-1">Účel zápůjčky (předmět, projekt, akce)</label>
                        <textarea name="ucel" id="ucel" rows="3" placeholder="Např. Natáčení školního projektu v předmětu Multimédia"
                                  class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('ucel') }}</textarea>
                    </div>

                    <div>
                        <button type="submit" class="bg-blue-600 text-white font-medium px-5 py-2.5 rounded-md hover:bg-blue-700 transition">
                            Odeslat žádost o rezervaci
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabulka vlastních rezervací -->
            <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Moje rezervace</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse border border-gray-200">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="border border-gray-200 px-4 py-2">Zařízení</th>
                                <th class="border border-gray-200 px-4 py-2">Termín</th>
                                <th class="border border-gray-200 px-4 py-2">Účel</th>
                                <th class="border border-gray-200 px-4 py-2">Stav žádosti</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($myReservations as $res)
                                <tr>
                                    <td class="border border-gray-200 px-4 py-2 font-medium">
                                        {{ $res->equipment->nazev }} <span class="text-xs text-gray-500">({{ $res->equipment->inventarni_cislo }})</span>
                                    </td>
                                    <td class="border border-gray-200 px-4 py-2">
                                        {{ $res->datum_od->format('d.m.Y') }} – {{ $res->datum_do->format('d.m.Y') }}
                                    </td>
                                    <td class="border border-gray-200 px-4 py-2">{{ $res->ucel }}</td>
                                    <td class="border border-gray-200 px-4 py-2">
                                        @if($res->stav === 'ceka_na_schvaleni')
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Čeká na schválení</span>
                                        @elseif($res->stav === 'schvaleno')
                                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Schváleno</span>
                                        @elseif($res->stav === 'zamitnuto')
                                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Zamítnuto</span>
                                        @else
                                            <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $res->stav }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="border border-gray-200 px-4 py-4 text-center text-gray-500">
                                        Zatím jste neodeslali žádnou rezervaci.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>