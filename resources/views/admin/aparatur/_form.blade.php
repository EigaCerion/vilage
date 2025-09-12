@props(['aparatur' => null])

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

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Nama</label>
        <input type="text" name="name"
            class="w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-800"
            value="{{ old('name', $aparatur->name ?? '') }}" required>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Jabatan</label>
        <input type="text" name="position"
            class="w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-800"
            value="{{ old('position', $aparatur->position ?? '') }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">No. Telepon</label>
        <input type="text" name="phone"
            class="w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-800"
            value="{{ old('phone', $aparatur->phone ?? '') }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email"
            class="w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-800"
            value="{{ old('email', $aparatur->email ?? '') }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Kelompok / Group</label>
        <input type="text" name="group"
            class="w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-800"
            value="{{ old('group', $aparatur->group ?? '') }}">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Urutan Tampil</label>
        <input type="number" name="sort_order"
            class="w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-800"
            value="{{ old('sort_order', $aparatur->sort_order ?? 0) }}">
    </div>
    {{-- Foto (selalu full width) --}}
    <div class="mt-4">
        <label class="block text-sm font-medium">Foto</label>
        <div class="flex flex-col md:flex-row md:items-center gap-4 mt-2">
            @if (!empty($aparatur?->photo))
                <img src="{{ asset('storage/' . $aparatur->photo) }}" class="h-24 w-24 object-cover rounded-lg shadow">
            @endif
            <input type="file" name="photo" accept="image/*"
                class="w-full rounded-lg border-gray-300 dark:border-neutral-600 dark:bg-neutral-800">
        </div>
        <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG (max 2MB)</p>
    </div>
</div>



<div class="flex gap-2 mt-6">
    <a href="{{ route('admin.aparatur.index') }}"
        class="px-4 py-2 rounded-lg border border-neutral-300 dark:border-neutral-600">
        Batal
    </a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
        Simpan
    </button>
</div>

@push('scripts')
    <script>
        document.getElementById('photo-input')?.addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview-photo');
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
