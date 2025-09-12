@extends('layouts.app')

@section('content')
    <!-- Hero -->
    <section class="h-36 sm:h-[40vh] flex items-center justify-center bg-blue-700 text-white">
        <div class="text-center px-4">
            <h1 class="text-2xl sm:text-4xl font-bold">{{ $profile->nama_desa ?? 'Profil Desa' }}</h1>
            <p class="mt-2 text-sm sm:text-lg">Mengenal lebih dekat Desa kita</p>
        </div>
    </section>

    <!-- Content -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Sejarah -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:col-span-2">
                <h2 class="text-lg sm:text-xl font-semibold text-blue-700 mb-3">📜 Sejarah</h2>
                <p class="text-gray-600">{{ $profile->sejarah }}</p>
            </div>

            <!-- Visi -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-lg sm:text-xl font-semibold text-green-700 mb-3">🌟 Visi</h2>
                <p class="text-gray-600">{{ $profile->visi }}</p>
            </div>

            <!-- Misi -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-lg sm:text-xl font-semibold text-purple-700 mb-3">🎯 Misi</h2>
                @php
                    // Pecah per baris atau titik-koma
                    $rawItems = preg_split("/\r\n|\n|\r|;/", (string) $profile->misi);
                @endphp
                <ul class="list-disc list-inside text-gray-600 space-y-1">
                    @foreach ($rawItems as $m)
                        @php
                            // Trim dan buang penomoran di depan: "1. ", "2) ", "3 - ", dst.
                            $clean = trim(preg_replace('/^\s*\d+[\.\)\-–]\s*/', '', $m));
                        @endphp
                        @if ($clean !== '')
                            <li>{{ $clean }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Geografis -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:col-span-2">
                <h2 class="text-lg sm:text-xl font-semibold text-orange-700 mb-3">🗺️ Geografis</h2>
                <p class="text-gray-600">{{ $profile->geografis }}</p>
            </div>

            <!-- Demografi -->
            <div class="bg-white rounded-xl shadow-lg p-6 md:col-span-2">
                <h2 class="text-lg sm:text-xl font-semibold text-pink-700 mb-3">👥 Demografi</h2>
                <p class="text-gray-600">{{ $profile->demografi }}</p>
            </div>
        </div>
    </section>

    <section class="py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
            <!-- Peta (Lebih responsif) -->
            <div class="md:col-span-2 rounded-xl overflow-hidden shadow-lg">
                @if (!empty($profile->map_embed))
                    @php
                        // Perbaiki atribut yang typo (high/wide) menjadi height/width
                        $embed = $profile->map_embed;
                        $embed = preg_replace_callback('/\b(high|wide)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', function($m) {
                            return str_ireplace(['high=', 'wide='], ['height=', 'width='], $m[0]);
                        }, $embed);
                    @endphp

                    <div class="w-full h-48 md:h-72 lg:h-[420px] map-embed-wrapper">
                        {!! $embed !!}
                    </div>
                    <style>
                        /* Pastikan iframe mengisi kontainer responsif */
                        .map-embed-wrapper iframe{width:100% !important;height:100% !important;border:0 !important}
                        .map-embed-wrapper iframe[style]{width:100% !important; height:100% !important;}
                    </style>
                @else
                    <div class="flex items-center justify-center h-48 md:h-72 bg-gray-200 text-gray-500">
                        <p>Peta belum tersedia</p>
                    </div>
                @endif
            </div>

            <!-- Kontak (card cantik) -->
            @php
                $alamat = $profile->alamat ?? 'Alamat desa belum diisi';
                $telepon = $profile->telepon ?? '-';
                $email = $profile->email ?? '-';
                $website = $profile->website ?? null;
                $gmaps_query = rawurlencode($profile->alamat ?? '');
                $gmaps_url = $gmaps_query ? 'https://www.google.com/maps/search/?api=1&query=' . $gmaps_query : null;
            @endphp

            <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg sm:text-xl font-semibold text-blue-700 mb-3">📞 Kontak & Lokasi</h2>
                    <p class="text-sm text-gray-500 mb-4">Hubungi atau lihat lokasi desa</p>

                    <div class="space-y-4">
                        <!-- Alamat -->
                        <div class="flex items-start gap-3">
                            <div class="text-blue-600 mt-1">
                                <!-- map-pin icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5 9 6.343 9 8s1.343 3 3 3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11c0 7-7 11-7 11s-7-4-7-11a7 7 0 1114 0z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div id="alamat-text" class="text-gray-700 break-words">{{ $alamat }}</div>
                                <div class="mt-2 flex flex-col sm:flex-row gap-2">
                                    <button onclick="copyToClipboard('alamat-text', this)"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 text-sm bg-blue-50 text-blue-700 rounded-md border border-blue-100 hover:bg-blue-100 w-full sm:w-auto justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16h8M8 12h8M8 8h8M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Salin Alamat
                                    </button>

                                    @if ($gmaps_url)
                                        <a href="{{ $gmaps_url }}" target="_blank" rel="noopener"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm bg-green-50 text-green-700 rounded-md border border-green-100 hover:bg-green-100 w-full sm:w-auto justify-center">
                                            Arah
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Telepon -->
                        <div class="flex items-center gap-3">
                            <div class="text-green-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5h2l2 5-1 2a11 11 0 006 6l2-1 5 2v2a2 2 0 01-2 2A19 19 0 013 5z" />
                                </svg>
                            </div>
                            <div class="text-gray-700">
                                <div class="text-sm font-medium">Telepon</div>
                                @if ($telepon !== '-')
                                    <a href="tel:{{ $profile->telepon }}"
                                        class="text-blue-600 hover:underline">{{ $telepon }}</a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-center gap-3">
                            <div class="text-purple-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12H8m0 0l4-4m-4 4l4 4" />
                                </svg>
                            </div>
                            <div class="text-gray-700">
                                <div class="text-sm font-medium">Email</div>
                                @if ($email !== '-')
                                    <a href="mailto:{{ $profile->email }}"
                                        class="text-blue-600 hover:underline">{{ $email }}</a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </div>
                        </div>

                        @if ($website)
                            <div class="flex items-center gap-3">
                                <div class="text-indigo-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 2l4 6-4 6-4-6 4-6zM2 22h20" />
                                    </svg>
                                </div>
                                <div class="text-gray-700">
                                    <div class="text-sm font-medium">Website</div>
                                    <a href="{{ $website }}" target="_blank" rel="noopener"
                                        class="text-blue-600 hover:underline break-all">{{ $website }}</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- CTA kecil -->
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <a href="{{ $gmaps_url ?? '#' }}" target="_blank" rel="noopener"
                        class="inline-flex items-center justify-center w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Lihat di Peta
                    </a>
                </div>
            </div>
        </div>

        <script>
            function copyToClipboard(id, btn) {
                const text = document.getElementById(id).innerText.trim();
                if (!navigator.clipboard) {
                    // Fallback
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    document.body.appendChild(ta);
                    ta.select();
                    try {
                        document.execCommand('copy');
                    } catch (e) {}
                    document.body.removeChild(ta);
                    showTemp(btn, 'Disalin');
                    return;
                }
                navigator.clipboard.writeText(text).then(function() {
                    showTemp(btn, 'Disalin');
                });
            }

            function showTemp(btn, text) {
                const orig = btn.innerHTML;
                btn.innerHTML = text;
                setTimeout(() => btn.innerHTML = orig, 1600);
            }
        </script>
    </section>
@endsection
