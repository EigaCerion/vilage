<div class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <article class="bg-white rounded-xl shadow-lg overflow-hidden">
            {{-- Gambar Utama --}}
            @if ($berita->gambar)
                <img class="w-full h-64 sm:h-96 object-cover" src="{{ Storage::url($berita->gambar) }}"
                    alt="{{ $berita->judul }}">
            @else
                {{-- Placeholder jika tidak ada gambar --}}
                <div class="w-full h-64 sm:h-96 bg-gray-200 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l-1.586-1.586a2 2 0 00-2.828 0L6 14"></path>
                    </svg>
                </div>
            @endif

            <div class="p-6 sm:p-10">
                {{-- Judul --}}
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight mb-4">
                    {{ $berita->judul }}
                </h1>

                {{-- Meta Info: Author dan Tanggal --}}
                <div class="flex items-center text-sm text-gray-500 mb-8">
                    <span>Oleh: {{ $berita->author ?? 'Admin' }}</span>
                    <span class="mx-2">&bull;</span>
                    <span>{{ $berita->published_at->format('d F Y') }}</span>
                </div>

                {{-- Konten Isi Berita --}}
                <div class="prose prose-lg max-w-none text-gray-700">
                    {!! $berita->isi !!}
                </div>

            </div>
        </article>

        {{-- Tombol Kembali --}}
        <div class="mt-10 text-center">
            <a href="{{ route('berita') }}"
                class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <svg class="-ml-1 mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar Berita
            </a>
        </div>

    </div>
</div>
