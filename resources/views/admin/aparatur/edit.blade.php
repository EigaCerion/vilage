<x-layouts.app :title="__('Edit Aparatur')">
    <div
        class="max-w-3xl mx-auto rounded-xl border border-neutral-200 dark:border-neutral-700 p-6 bg-white dark:bg-neutral-900">
        <h2 class="text-lg font-semibold mb-4">Edit Aparatur Desa</h2>

        <form action="{{ route('admin.aparatur.update', $aparatur->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.aparatur._form', ['aparatur' => $aparatur])
        </form>
    </div>
</x-layouts.app>
