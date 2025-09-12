<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    {{-- Header Halaman --}}
    <header class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Informasi Publik (PPID)</h1>
        <p class="mt-2 text-lg text-gray-600">Temukan informasi dan dokumen publik yang disediakan oleh Pemerintah Desa.</p>
    </header>

    {{-- Filter dan Pencarian --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="md:col-span-2">
            <label for="search" class="sr-only">Cari Dokumen</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <input 
                    wire:model.live.debounce.300ms="search"
                    type="text" 
                    id="search" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5" 
                    placeholder="Cari berdasarkan judul dokumen...">
            </div>
        </div>
        <div>
            <label for="category" class="sr-only">Kategori</label>
            <select 
                wire:model.live="category"
                id="category" 
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Tabel Informasi --}}
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">Judul Dokumen</th>
                    <th scope="col" class="px-6 py-3">Kategori</th>
                    <th scope="col" class="px-6 py-3">Tanggal Publikasi</th>
                    <th scope="col" class="px-6 py-3">
                        <span class="sr-only">Aksi</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($documents as $doc)
                    <tr wire:key="{{ $doc->id }}" class="bg-white border-b hover:bg-gray-50">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900">
                            {{ $doc->title }}
                            @if($doc->description)
                                <p class="text-xs text-gray-500 font-normal mt-1">{{ $doc->description }}</p>
                            @endif
                        </th>
                        <td class="px-6 py-4">
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">{{ $doc->category }}</span>
                        </td>
                        <td class="px-6 py-4">
                            {{ $doc->published_at ? $doc->published_at->format('d F Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($doc->public_file_url)
                                <a href="{{ $doc->public_file_url }}" target="_blank" class="font-medium text-blue-600 hover:underline">
                                    Unduh
                                </a>
                            @else
                                <span class="text-gray-400">Tidak ada file</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <h3 class="text-lg font-semibold">Data tidak ditemukan</h3>
                                <p>Coba ubah filter atau kata kunci pencarian Anda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginasi --}}
    <div class="mt-6">
        {{ $documents->links() }}
    </div>

</div>