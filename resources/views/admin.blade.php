<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Administrace – Správa rezervací a techniky') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Notifikace -->
            @if (session('success'))
                <div class="p-4 bg-green-50 border border-green-400 text-green-700 rounded-md text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-red-50 border border-red-400 text-red-700 rounded-md text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-red-50 border border-red-400 text-red-700 rounded-md text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. SEKCE: Správa rezervací (Schvalování a zamítání) -->
            <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Žádosti o rezervaci techniky</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse border border-gray-200">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="border border-gray-200 px-3 py-2">Žadatel</th>
                                <th class="border border-gray-200 px-3 py-2">Zařízení</th>
                                <th class="border border-gray-200 px-3 py-2">Termín</th>
                                <th class="border border-gray-200 px-3 py-2">Účel</th>
                                <th class="border border-gray-200 px-3 py-2">Stav</th>
                                <th class="border border-gray-200 px-3 py-2">Akce správce</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $res)
                                <tr>
                                    <td class="border border-gray-200 px-3 py-2">
                                        <div class="font-medium">{{ $res->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $res->user->email }}</div>
                                    </td>
                                    <td class="border border-gray-200 px-3 py-2">
                                        {{ $res->equipment->nazev }}
                                        <span class="block text-xs text-gray-500">{{ $res->equipment->inventarni_cislo }}</span>
                                    </td>
                                    <td class="border border-gray-200 px-3 py-2 whitespace-nowrap">
                                        {{ $res->datum_od->format('d.m.Y') }} – {{ $res->datum_do->format('d.m.Y') }}
                                    </td>
                                    <td class="border border-gray-200 px-3 py-2">{{ $res->ucel }}</td>
                                    <td class="border border-gray-200 px-3 py-2">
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
                                    <td class="border border-gray-200 px-3 py-2">
                                        @if($res->stav === 'ceka_na_schvaleni')
                                            <div class="flex items-center gap-2">
                                                <form action="{{ route('admin.rezervace.approve', $res) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-xs font-medium hover:bg-green-700 transition">
                                                        Schválit
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.rezervace.reject', $res) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-medium hover:bg-red-700 transition">
                                                        Zamítnout
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Vyřízeno</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border border-gray-200 px-4 py-4 text-center text-gray-500">
                                        Žádné rezervace k zobrazení.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 2. SEKCE: Přidání nové techniky a úprava stávající -->
            <div class="bg-white shadow-sm rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Evidence školní techniky (Přidání a úprava)</h3>

                <!-- Formulář pro přidání nového kusu -->
                <form action="{{ route('admin.technika.store') }}" method="POST" class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
                    @csrf
                    <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">+ Přidat nové zařízení</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Název zařízení *</label>
                            <input type="text" name="nazev" value="{{ old('nazev') }}" placeholder="Např. MacBook Pro 14" class="w-full border-gray-300 rounded-md text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Inventární číslo *</label>
                            <input type="text" name="inventarni_cislo" value="{{ old('inventarni_cislo') }}" placeholder="Např. INV-2026-01" class="w-full border-gray-300 rounded-md text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Kategorie *</label>
                            <input type="text" name="kategorie" value="{{ old('kategorie') }}" placeholder="Notebooky, Foto/Video, Audio..." class="w-full border-gray-300 rounded-md text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Stav *</label>
                            <select name="stav" class="w-full border-gray-300 rounded-md text-sm">
                                <option value="dostupne">Dostupné</option>
                                <option value="v_servisu">V servisu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Umístění *</label>
                            <input type="text" name="umisteni" value="{{ old('umisteni') }}" placeholder="Např. Kabinet IT – skříň A" class="w-full border-gray-300 rounded-md text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Popis / příslušenství</label>
                            <input type="text" name="popis" value="{{ old('popis') }}" placeholder="Nabíječka, brašna, parametry..." class="w-full border-gray-300 rounded-md text-sm">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="bg-blue-600 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            Uložit nové zařízení
                        </button>
                    </div>
                </form>

                <!-- Seznam stávající techniky s rozbalovací editací -->
                <div class="space-y-3">
                    @foreach($equipments as $eq)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex flex-wrap justify-between items-center gap-2">
                                <div>
                                    <span class="font-bold text-gray-900">{{ $eq->nazev }}</span>
                                    <span class="text-xs text-gray-500 ml-2">({{ $eq->inventarni_cislo }})</span>
                                    <div class="text-xs text-gray-600 mt-1">
                                        Kategorie: <strong>{{ $eq->kategorie }}</strong> | Umístění: <strong>{{ $eq->umisteni }}</strong> | Stav: <strong>{{ $eq->stav }}</strong>
                                    </div>
                                </div>
                            </div>

                            <details class="mt-3">
                                <summary class="cursor-pointer text-sm font-medium text-blue-600 hover:text-blue-800 select-none">
                                    Upravit údaje zařízení
                                </summary>
                                <form action="{{ route('admin.technika.update', $eq) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-3 pt-3 border-t border-gray-100">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Název</label>
                                        <input type="text" name="nazev" value="{{ $eq->nazev }}" class="w-full border-gray-300 rounded-md text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Inventární číslo</label>
                                        <input type="text" name="inventarni_cislo" value="{{ $eq->inventarni_cislo }}" class="w-full border-gray-300 rounded-md text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Kategorie</label>
                                        <input type="text" name="kategorie" value="{{ $eq->kategorie }}" class="w-full border-gray-300 rounded-md text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Stav</label>
                                        <select name="stav" class="w-full border-gray-300 rounded-md text-sm">
                                            <option value="dostupne" {{ $eq->stav === 'dostupne' ? 'selected' : '' }}>Dostupné</option>
                                            <option value="vypujceno" {{ $eq->stav === 'vypujceno' ? 'selected' : '' }}>Vypůjčeno</option>
                                            <option value="v_servisu" {{ $eq->stav === 'v_servisu' ? 'selected' : '' }}>V servisu</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Umístění</label>
                                        <input type="text" name="umisteni" value="{{ $eq->umisteni }}" class="w-full border-gray-300 rounded-md text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-600 mb-1">Popis</label>
                                        <input type="text" name="popis" value="{{ $eq->popis }}" class="w-full border-gray-300 rounded-md text-sm">
                                    </div>
                                    <div class="md:col-span-3">
                                        <button type="submit" class="bg-amber-600 text-white text-sm font-medium px-4 py-1.5 rounded-md hover:bg-amber-700 transition">
                                            Uložit úpravy
                                        </button>
                                    </div>
                                </form>
                            </details>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>