<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $equipment->nazev }}
            </h2>
            <a href="{{ route('katalog') }}" class="text-sm text-blue-600 hover:underline">&larr; Zpět do katalogu</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Karta zařízení -->
            <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                <div class="flex flex-wrap justify-between items-start gap-4 border-b pb-4 mb-4">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 px-2.5 py-1 rounded">
                            {{ $equipment->kategorie }}
                        </span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-2">{{ $equipment->nazev }}</h1>
                        <p class="text-sm text-gray-500 mt-1">Inventární číslo: <strong>{{ $equipment->inventarni_cislo }}</strong></p>
                    </div>

                    <div class="text-right">
                        @if($equipment->stav === 'dostupne')
                            <span class="inline-block text-sm font-semibold bg-green-100 text-green-800 px-3 py-1 rounded-full">Dostupné k zapůjčení</span>
                        @elseif($equipment->stav === 'vypujceno')
                            <span class="inline-block text-sm font-semibold bg-amber-100 text-amber-800 px-3 py-1 rounded-full">Aktuálně vypůjčeno</span>
                        @else
                            <span class="inline-block text-sm font-semibold bg-red-100 text-red-800 px-3 py-1 rounded-full">V servisu</span>
                        @endif
                        <p class="text-sm text-gray-600 mt-2">Umístění: <strong>{{ $equipment->umisteni }}</strong></p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-2">Popis a technické parametry</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $equipment->popis ?? 'Podrobný popis není k dispozici.' }}</p>
                </div>

                @if($equipment->stav !== 'v_servisu')
                    <a href="{{ route('rezervace.create', ['equipment_id' => $equipment->id]) }}"
                       class="inline-block bg-blue-600 text-white font-medium px-5 py-2.5 rounded-md hover:bg-blue-700 transition">
                        Vytvořit rezervaci tohoto zařízení
                    </a>
                @else
                    <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
                        Zařízení je momentálně v servisu a nelze na něj vytvářet nové rezervace.
                    </div>
                @endif
            </div>

            <!-- Přehled obsazených termínů -->
            <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-3">Obsazené a schválené termíny</h3>
                @if($reservations->isEmpty())
                    <p class="text-sm text-gray-500">Pro toto zařízení zatím nejsou naplánovány žádné schválené rezervace.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse border border-gray-200">
                            <thead class="bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="border border-gray-200 px-4 py-2">Od</th>
                                    <th class="border border-gray-200 px-4 py-2">Do</th>
                                    <th class="border border-gray-200 px-4 py-2">Stav</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservations as $res)
                                    <tr>
                                        <td class="border border-gray-200 px-4 py-2">{{ $res->datum_od->format('d.m.Y') }}</td>
                                        <td class="border border-gray-200 px-4 py-2">{{ $res->datum_do->format('d.m.Y') }}</td>
                                        <td class="border border-gray-200 px-4 py-2 font-medium text-amber-700">
                                            {{ $res->stav === 'schvaleno' ? 'Schváleno (obsazeno)' : 'Vypůjčeno' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>