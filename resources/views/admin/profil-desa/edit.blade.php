<x-layouts.app :title="__('Edit Profil Desa')">
    <div class="md:w-full  max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
            class="max-w-4xl mx-auto p-6 rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900">

            <h2 class="text-2xl font-semibold mb-6 text-center">Edit Profil Desa</h2>

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi error --}}
            @if ($errors->any())
                <div class="p-3 mb-4 text-red-700 bg-red-100 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profil-desa.update', $profile->id) }}" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Grid 2 kolom: logo + form utama --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Kolom kiri: Logo --}}
                    <div class="flex flex-col items-center md:items-start">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Logo Desa</label>

                        {{-- Flex logo lama & baru: stack di HP, sejajar di desktop --}}
                        <div class="flex flex-col sm:flex-row sm:space-x-6 space-y-6 sm:space-y-0">
                            {{-- Logo lama --}}
                            <div class="flex flex-col items-center">
                                <span class="text-xs text-gray-500 mb-1">Logo Saat Ini</span>
                                <div
                                    class="h-28 w-28 flex items-center justify-center border border-gray-300 rounded-lg shadow bg-white mx-auto md:mx-0">
                                    @if ($profile->logo)
                                        <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo Lama"
                                            class="h-24 w-24 object-contain rounded">
                                    @else
                                        <span class="text-xs text-gray-400">Belum ada</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Logo baru --}}
                            <div class="flex flex-col items-center">
                                <span class="text-xs text-gray-500 mb-1">Logo Baru</span>
                                <div
                                    <div class="h-28 w-28 flex items-center justify-center border-2 border-dashed border-gray-400 rounded-lg bg-neutral-50 dark:bg-neutral-800 mx-auto md:mx-0">
                                    <img id="preview-logo" class="h-24 w-24 object-contain rounded hidden">
                                </div>
                            </div>
                        </div>

                        {{-- Tombol upload --}}
                        <label
                            class="mt-4 flex items-center px-5 py-2 bg-blue-600 text-white rounded-lg cursor-pointer hover:bg-blue-700 transition">
                            Pilih Logo
                            <input type="file" name="logo" id="logo-input" class="hidden" accept="image/*" />
                        </label>

                        <p class="mt-2 text-xs text-gray-500 text-center">PNG, JPG, JPEG, atau SVG (max 2MB)</p>
                    </div>

                    {{-- Kolom kanan: Data Form --}}
                    <div class="space-y-4 w-full">
                        <div>
                            <label class="block font-medium mb-1">Nama Desa</label>
                            <input type="text" name="nama_desa"
                                class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700"
                                value="{{ old('nama_desa', $profile->nama_desa) }}" required>
                        </div>

                        <div>
                            <label class="block font-medium mb-1">Visi Desa</label>
                            <textarea name="visi" rows="2"
                                class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700">{{ old('visi', $profile->visi) }}</textarea>
                        </div>

                        <div>
                            <label class="block font-medium mb-1">Misi Desa</label>
                            <textarea name="misi" rows="3"
                                class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700">{{ old('misi', $profile->misi) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Field tambahan --}}
                <div class="space-y-4">
                    <div>
                        <label class="block font-medium mb-1">Geografis Desa</label>
                        <input type="text" name="geografis"
                            class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700"
                            value="{{ old('geografis', $profile->geografis) }}">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Demografi Desa</label>
                        <input type="text" name="demografi"
                            class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700"
                            value="{{ old('demografi', $profile->demografi) }}">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Alamat</label>
                        <textarea name="alamat"
                            class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700">{{ old('alamat', $profile->alamat) }}</textarea>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Telepon</label>
                        <input type="text" name="telepon"
                            class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700"
                            value="{{ old('telepon', $profile->telepon) }}">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Email</label>
                        <input type="email" name="email"
                            class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700"
                            value="{{ old('email', $profile->email) }}">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Embed Google Maps</label>
                        <textarea name="map_embed" rows="3"
                            class="w-full border border-gray-300 rounded-lg p-2 dark:bg-neutral-800 dark:border-neutral-700">{{ old('map_embed', $profile->map_embed) }}</textarea>
                        <small class="text-gray-500">Masukkan kode <code>&lt;iframe&gt;</code> dari Google Maps</small>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('logo-input').addEventListener('change', function(event) {
                const file = event.target.files[0];
                const preview = document.getElementById('preview-logo');
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush
</x-layouts.app>
