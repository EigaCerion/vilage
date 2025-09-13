<div class="bg-white text-gray-800">

    {{-- Header --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white py-12 text-center px-4">
        <h1 class="text-3xl md:text-4xl font-bold">PPID Desa</h1>
        <p class="mt-2 text-base md:text-lg text-blue-100 max-w-2xl mx-auto">
            Pusat Informasi & Layanan Permohonan Data Publik Desa
        </p>
    </div>

    {{-- Search + Filter --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">
            <div class="flex-1">
                <input type="text" wire:model.debounce.500ms="search" placeholder="Cari dokumen atau informasi..."
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>
            <div>
                <select wire:model="category"
                    class="border rounded-lg px-4 py-2 w-full md:w-auto focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Daftar Dokumen --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @if ($documents->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($documents as $doc)
                    <div class="p-5 bg-gray-50 rounded-xl shadow hover:shadow-md transition">
                        <h2 class="text-lg font-semibold text-gray-900 mb-2">
                            {{ $doc->title }}
                        </h2>
                        <p class="text-sm text-gray-600 mb-3 line-clamp-3">
                            {{ $doc->description }}
                        </p>
                        <div class="flex flex-wrap items-center justify-between text-sm text-gray-500 gap-2">
                            <span>{{ $doc->category }}</span>
                            <span>{{ $doc->published_at->format('d M Y') }}</span>
                        </div>
                        <div class="mt-3">
                            <a href="{{ asset('storage/' . $doc->file) }}" target="_blank"
                                class="inline-block text-blue-600 hover:text-blue-800 font-medium text-sm">
                                📄 Lihat Dokumen
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
               {{ $documents->onEachSide(1)->links('vendor.livewire.tailwind') }}
            </div>
        @else
            <p class="text-center text-gray-600 py-8">
                Tidak ada dokumen ditemukan.
            </p>
        @endif
    </div>

    {{-- Alur Permohonan Informasi --}}
    <div class="bg-gray-50 mt-12 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">
                Alur Permohonan Informasi
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
                {{-- Step 1 --}}
                <div class="flex flex-col items-center">
                    <img src="{{ asset('images/ppid/undraw_fill-forms_npwp.svg') }}" alt="Ajukan Permohonan"
                        class="w-20 h-20 sm:w-24 sm:h-24 mb-3">
                    <p class="text-sm md:text-base text-gray-700 font-medium text-center">
                        Ajukan Permohonan
                    </p>
                </div>

                {{-- Step 2 --}}
                <div class="flex flex-col items-center">
                    <img src="{{ asset('images/ppid/undraw_random-thoughts_goca.svg') }}" alt="Verifikasi & Registrasi"
                        class="w-20 h-20 sm:w-24 sm:h-24 mb-3">
                    <p class="text-sm md:text-base text-gray-700 font-medium text-center">
                        Verifikasi & Registrasi
                    </p>
                </div>

                {{-- Step 3 --}}
                <div class="flex flex-col items-center">
                    <img src="{{ asset('images/ppid/undraw_steps_s8km.svg') }}" alt="Proses Informasi"
                        class="w-20 h-20 sm:w-24 sm:h-24 mb-3">
                    <p class="text-sm md:text-base text-gray-700 font-medium text-center">
                        Proses Informasi
                    </p>
                </div>

                {{-- Step 4 --}}
                <div class="flex flex-col items-center">
                    <img src="{{ asset('images/ppid/undraw_project-completed_fwjq.svg') }}" alt="Penyerahan Hasil"
                        class="w-20 h-20 sm:w-24 sm:h-24 mb-3">
                    <p class="text-sm md:text-base text-gray-700 font-medium text-center">
                        Penyerahan Hasil
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Kontak --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">
            Hubungi PPID Desa
        </h2>
        <p class="text-gray-600 mb-6">
            Untuk permohonan informasi lebih lanjut, silakan hubungi kontak berikut:
        </p>
        <div class="flex flex-col md:flex-row items-center justify-center gap-6 text-gray-700">
            <div class="flex items-center gap-2">
                📞 <span>0812-3456-7890</span>
            </div>
            <div class="flex items-center gap-2">
                ✉️ <span>ppid@desa.id</span>
            </div>
            <div class="flex items-center gap-2">
                📍 <span>Jl. Desa Sejahtera No. 1</span>
            </div>
        </div>
    </div>
</div>
