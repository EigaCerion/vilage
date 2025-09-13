<div>
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            
            {{-- Header --}}
            <div class="text-center">
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">Berita & Informasi Desa</h1>
                <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500">Ikuti perkembangan dan informasi terbaru dari desa kami.</p>
            </div>

            {{-- Grid Berita --}}
            @if ($beritas->count() > 0)
                <div class="mt-12 max-w-lg mx-auto grid gap-8 lg:grid-cols-3 lg:max-w-none">
                    @foreach ($beritas as $berita)
                        <div class="flex flex-col rounded-lg shadow-lg overflow-hidden transform hover:-translate-y-1 transition-transform duration-300">
                            <a href="{{ route('berita.show', $berita) }}" class="flex-shrink-0">
                                @if ($berita->gambar)
                                    <img class="h-48 w-full object-cover" src="{{ Storage::url($berita->gambar) }}" alt="{{ $berita->judul }}">
                                @else
                                    <div class="h-48 w-full bg-gray-200 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l-1.586-1.586a2 2 0 00-2.828 0L6 14"></path></svg>
                                    </div>
                                @endif
                            </a>
                            <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                                <div class="flex-1">
                                    <a href="{{ route('berita.show', $berita) }}" class="block mt-2">
                                        <p class="text-xl font-semibold text-gray-900 hover:text-indigo-700 transition-colors">{{ $berita->judul }}</p>
                                        <p class="mt-3 text-base text-gray-500">{{ Str::limit(strip_tags($berita->isi), 120) }}</p>
                                    </a>
                                </div>
                                <div class="mt-6 flex items-center">
                                    <div class="text-sm text-gray-500">
                                        <time datetime="{{ $berita->published_at->toDateString() }}">
                                            {{ $berita->published_at->format('d F Y') }}
                                        </time>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginasi --}}
                <div class="mt-10">
                    {{ $beritas->links() }}
                </div>

            @else
                <div class="mt-12 text-center">
                    <h3 class="text-lg font-medium text-gray-900">Belum Ada Berita</h3>
                    <p class="mt-1 text-sm text-gray-500">Saat ini belum ada berita yang dipublikasikan. Silakan kembali lagi nanti.</p>
                </div>
            @endif

        </div>
    </div>
</div>