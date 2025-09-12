<x-layouts.app :title="__('Staff Desa')">
    <div class="flex flex-col gap-4">
        <div
            class="rounded-xl border border-neutral-200 dark:border-neutral-700 
                    p-4 sm:p-6 bg-white dark:bg-neutral-900">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-4">
                <h2 class="text-lg font-semibold">Daftar Staff Desa</h2>
                <a href="{{ route('admin.aparatur.create') }}"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white text-center hover:bg-blue-700 w-full sm:w-auto">
                    + Tambah Staff
                </a>
            </div>

            <!-- Search -->
            <form method="GET" action="{{ route('admin.aparatur.index') }}" class="flex flex-col sm:flex-row gap-2 mb-6">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau jabatan..."
                    class="px-3 py-2 rounded-lg border border-neutral-300 dark:border-neutral-700
                           bg-white dark:bg-neutral-800 text-sm w-full sm:w-64">
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 w-full sm:w-auto">
                    Cari
                </button>
            </form>

            <!-- Grid Staff -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-6">
                @forelse ($staff as $item)
                    <div
                        class="rounded-xl border border-neutral-200 dark:border-neutral-700 
                                bg-white dark:bg-neutral-800 p-4 flex flex-col items-center text-center">
                        @php
                            $avatar = $item->thumb ?? ($item->photo ?? null);
                            if ($avatar && !str_starts_with($avatar, 'http') && !str_starts_with($avatar, 'data:')) {
                                $avatar = asset('storage/' . ltrim($avatar, '/'));
                            }
                        @endphp

                        <img src="{{ $avatar ?? asset('images/avatar-default.svg') }}" alt="{{ $item->name }}"
                            class="w-20 h-20 rounded-full object-cover mb-3">

                        <h3 class="text-base font-semibold">{{ $item->name }}</h3>
                        <p class="text-sm text-neutral-600 dark:text-neutral-400">{{ $item->position }}</p>

                        <!-- Actions -->
                        <div class="flex flex-wrap justify-center gap-2 mt-4 w-full">
                            <a href="{{ route('admin.aparatur.edit', $item->id) }}"
                                class="px-3 py-1 rounded-lg bg-yellow-500 text-white text-sm hover:bg-yellow-600 w-20 text-center">
                                Edit
                            </a>
                            <form action="{{ route('admin.aparatur.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus data ini?')" class="w-20">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 rounded-lg bg-red-600 text-white text-sm hover:bg-red-700 w-full">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-neutral-500 col-span-full text-center">Belum ada data staff.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $staff->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
