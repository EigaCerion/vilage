@props(['person'])

<a
    class="staff-card group flex flex-col items-center rounded-xl bg-white p-6 text-center shadow-md transition hover:shadow-lg">

    {{-- Foto --}}
    <div
        class="mb-4 h-28 w-28 flex-shrink-0 overflow-hidden rounded-full bg-gray-100 ring-2 ring-gray-200 transition group-hover:ring-emerald-400">
        <img src="{{ $person->photo_url }}" alt="Foto {{ $person->name }}" class="h-full w-full object-cover"
            loading="lazy">
    </div>

    {{-- Info Utama --}}
    <div class="flex-grow">
        <h3 class="text-lg font-semibold text-gray-800">{{ $person->name }}</h3>
        <p class="text-sm text-gray-500">{{ $person->position }}</p>
    </div>

    {{-- Info Kontak (dengan Ikon) --}}
    <div class="mt-4 space-y-2 border-t border-gray-100 pt-4 text-sm">
        @if (!empty($person->phone))
            <div class="flex items-center gap-2 text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span>{{ $person->phone }}</span>
            </div>
        @endif
        @if (!empty($person->email))
            <div class="flex items-center gap-2 text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span class="truncate">{{ $person->email }}</span>
            </div>
        @endif
    </div>
</a>
