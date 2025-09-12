<x-layouts.app :title="__('Tambah Aparatur')">
    <div class="max-w-3xl mx-auto rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-neutral-900">
        <h2 class="text-lg font-semibold mb-4">Tambah Aparatur Desa</h2>

        <form action="{{ route('admin.aparatur.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.aparatur._form')
        </form>
    </div>
</x-layouts.app>