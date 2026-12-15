<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Katalog školní techniky') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtrační lišta (Vanilla JS) -->
            <div class="bg-white p-4 rounded-lg shadow-sm mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="searchInput" class="block text-sm font-medium text-gray-700 mb-1">Vyhledat název nebo inventární číslo</label>
                    <input type="text" id="searchInput" placeholder="Např. MacBook, INV-001..." class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="categoryFilter" class="block text-sm font-medium text-gray-700 mb-1">Kategorie</label>
                    <select id="categoryFilter" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Všechny kategorie</option>
                        @foreach($equipments->pluck('kategorie')->unique() as $kategorie)
                            <option value="{{ mb_strtolower($kategorie) }}">{{ $kategorie }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="statusFilter" class="block text-sm font-medium text-gray-700 mb-1">Stav zařízení</label>
                    <select id="statusFilter" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Všechny stavy</option>
                        <option value="dostupne">Dostupné</option>
                        <option value="vypujceno">Vypůjčeno</option>
                        <option value="v_servisu">V servisu</option>
                    </select>
                </div>
            </div>

            <!-- Katalog karet techniky -->
            <div id="equipmentGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($equipments as $eq)
                    <div class="equipment-card bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col justify-between"
                         data-name="{{ mb_strtolower($eq->nazev . ' ' . $eq->inventarni_cislo) }}"
                         data-category="{{ mb_strtolower($eq->kategorie) }}"
                         data-status="{{ $eq->stav }}">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded">
                                    {{ $eq->kategorie }}
                                </span>

                                @if($eq->stav === 'dostupne')
                                    <span class="text-xs font-semibold bg-green-100 text-green-800 px-2.5 py-0.5 rounded-full">Dostupné</span>
                                @elseif($eq->stav === 'vypujceno')
                                    <span class="text-xs font-semibold bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">Vypůjčeno</span>
                                @else
                                    <span class="text-xs font-semibold bg-red-100 text-red-800 px-2.5 py-0.5 rounded-full">V servisu</span>
                                @endif
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 mt-2">{{ $eq->nazev }}</h3>
                            <p class="text-xs text-gray-500 mb-3">Inv. č.: {{ $eq->inventarni_cislo }} | Umístění: {{ $eq->umisteni }}</p>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-3">{{ $eq->popis ?? 'Bez podrobného popisu.' }}</p>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-2">
                            <a href="{{ route('zarizeni.show', $eq) }}" class="text-sm font-medium text-gray-700 hover:text-blue-600">
                                Detail zařízení &rarr;
                            </a>

                            @if($eq->stav !== 'v_servisu')
                                <a href="{{ route('rezervace.create', ['equipment_id' => $eq->id]) }}" class="bg-blue-600 text-white text-sm font-medium px-3 py-1.5 rounded hover:bg-blue-700 transition">
                                    Rezervovat
                                </a>
                            @else
                                <span class="text-xs text-gray-400 italic">Nedostupné</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-6 rounded-lg shadow-sm text-center text-gray-500">
                        V evidenci zatím není žádná školní technika.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const statusFilter = document.getElementById('statusFilter');
            const cards = document.querySelectorAll('.equipment-card');

            function filterCards() {
                const search = searchInput.value.toLowerCase().trim();
                const category = categoryFilter.value;
                const status = statusFilter.value;

                cards.forEach(card => {
                    const matchSearch = card.dataset.name.includes(search);
                    const matchCategory = !category || card.dataset.category === category;
                    const matchStatus = !status || card.dataset.status === status;

                    card.style.display = (matchSearch && matchCategory && matchStatus) ? 'flex' : 'none';
                });
            }

            searchInput.addEventListener('input', filterCards);
            categoryFilter.addEventListener('change', filterCards);
            statusFilter.addEventListener('change', filterCards);
        });
    </script>
</x-app-layout>