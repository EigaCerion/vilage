@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-12 space-y-12">
        {{-- Header --}}
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 pb-6">
            <div>
                <h1 class="text-3xl font-bold text-emerald-800">Aparatur Desa</h1>
                <p class="text-gray-600 mt-1">Daftar aparatur yang bekerja untuk pelayanan desa.</p>
            </div>

            {{-- Kolom Pencarian dengan Ikon --}}
            <div class="relative w-full sm:w-auto">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    {{-- Ikon SVG dari Heroicons --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="search" id="search" placeholder="Cari nama / jabatan..."
                    class="block w-full sm:w-72 rounded-lg text-gray-900 border-gray-300 py-2 pl-10 pr-4 shadow-sm transition duration-150 ease-in-out focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 focus:ring-opacity-50">
            </div>
        </header>

        {{-- Struktur Organisasi --}}
        @if (isset($groups) && collect($groups)->filter()->count())
            <section>
                <h2 class="text-2xl font-semibold text-emerald-800 mb-6">Struktur Organisasi</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach ($groups as $title => $members)
                        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-5">
                            <h3 class="font-semibold text-lg text-emerald-700 mb-3">{{ $title }}</h3>
                            @if (count($members))
                                <ul class="space-y-3 text-sm text-gray-700">
                                    @foreach ($members as $member)
                                        <li>
                                            <a href="{{ route('aparatur.show', $member) }}"
                                                class="flex items-center gap-3 group">
                                                <div
                                                    class="w-12 h-12 rounded-full overflow-hidden bg-gray-100 flex-shrink-0 ring-2 ring-gray-200 group-hover:ring-emerald-400 transition">
                                                    {{-- Gunakan accessor yang sudah dibuat! --}}
                                                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}"
                                                        class="w-full h-full object-cover">
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-800">{{ $member->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $member->position }}</div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-gray-500">Belum ada anggota.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Daftar Aparatur --}}
        <section>
            <h2 class="text-2xl font-semibold text-emerald-800 mb-6">Daftar Aparatur</h2>
            @if (isset($staff) && $staff->count())
                <div id="staffGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                    @foreach ($staff as $person)
                        {{-- Panggil Blade Component yang sudah dibuat --}}
                        <x-staff-card :person="$person" />
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-xl shadow-md p-10 text-center text-gray-600">
                    <img src="{{ asset('images/avatar-default.svg') }}" alt="Empty"
                        class="mx-auto w-20 h-20 opacity-50 mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Belum ada data aparatur</h3>
                    <p class="mt-2">Data aparatur belum diinput. Anda bisa menambahkan melalui dashboard admin.</p>
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const search = document.getElementById('search');
            const cards = document.querySelectorAll('.staff-card');
            const grid = document.getElementById('staffGrid');

            if (!search || !cards.length) return;

            // Optional: Tambahkan pesan jika tidak ada hasil
            let noResultsMessage = grid.querySelector('.no-results');
            if (!noResultsMessage) {
                noResultsMessage = document.createElement('p');
                noResultsMessage.className = 'text-center text-gray-500 col-span-full hidden';
                noResultsMessage.innerText = 'Aparatur tidak ditemukan.';
                noResultsMessage.classList.add('no-results');
                grid.appendChild(noResultsMessage);
            }

            search.addEventListener('input', e => {
                const q = e.target.value.toLowerCase().trim();
                let visibleCount = 0;
                cards.forEach(card => {
                    const text = card.innerText.toLowerCase();
                    const isVisible = q === '' || text.includes(q);
                    card.style.display = isVisible ? '' : 'none';
                    if (isVisible) visibleCount++;
                });

                // Tampilkan pesan jika tidak ada hasil
                noResultsMessage.style.display = visibleCount === 0 ? 'block' : 'none';
            });
        });
    </script>
@endpush
