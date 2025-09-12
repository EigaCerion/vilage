@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-emerald-800 mb-6">Organisasi Desa</h1>

        <p class="text-gray-600 mb-6">Struktur organisasi aparat desa. Klik nama untuk detail.</p>

        {{-- Kepala Desa centered --}}
        @if(!empty($groups['Kepala Desa'][0]))
            @php $kepala = $groups['Kepala Desa'][0]; @endphp
            <div class="flex justify-center mb-8">
                <div class="text-center">
                    <div class="w-36 h-36 rounded-full overflow-hidden mx-auto mb-4">
                        @php
                            $photoUrl = null;
                            if (!empty($kepala->photo)) {
                                if (str_starts_with($kepala->photo, 'http') || str_starts_with($kepala->photo, 'data:')) {
                                    $photoUrl = $kepala->photo;
                                } else {
                                    $photoUrl = asset('storage/' . ltrim($kepala->photo, '/'));
                                }
                            }
                        @endphp
                        @if($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $kepala->name }}" class="w-full h-full object-cover">
                        @else
                            <img src="{{ asset('images/avatar-default.svg') }}" alt="Avatar" class="w-full h-full">
                        @endif
                    </div>
                    <div class="font-semibold text-lg">{{ $kepala->name }}</div>
                    <div class="text-sm text-gray-500">{{ $kepala->position }}</div>
                </div>
            </div>
        @endif

        {{-- Sekretariat & Urusan in columns --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="font-semibold mb-3">Sekretariat</h3>
                @if(!empty($groups['Sekretariat']))
                    <ul class="space-y-3">
                        @foreach($groups['Sekretariat'] as $m)
                            <li class="flex items-center">
                                <div class="w-12 h-12 rounded-full overflow-hidden mr-3">
                                                @php
                                                    $photoUrl = null;
                                                    if (!empty($m->thumb)) {
                                                        $photoUrl = str_starts_with($m->thumb, 'http') || str_starts_with($m->thumb, 'data:') ? $m->thumb : asset('storage/' . ltrim($m->thumb, '/'));
                                                    } elseif (!empty($m->photo)) {
                                                        $photoUrl = str_starts_with($m->photo, 'http') || str_starts_with($m->photo, 'data:') ? $m->photo : asset('storage/' . ltrim($m->photo, '/'));
                                                    }
                                                @endphp
                                                @if($photoUrl)
                                                    <img src="{{ $photoUrl }}" alt="{{ $m->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <img src="{{ asset('images/avatar-default.svg') }}" alt="Avatar" class="w-full h-full">
                                                @endif
                                </div>
                                <div>
                                    <div class="font-medium">{{ $m->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $m->position }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-sm text-gray-500">Belum ada anggota.</div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="font-semibold mb-3">Urusan</h3>
                @if(!empty($groups['Urusan']))
                    <ul class="space-y-3">
                        @foreach($groups['Urusan'] as $m)
                            <li class="flex items-center">
                                <div class="w-12 h-12 rounded-full overflow-hidden mr-3">
                                    @php
                                        $photoUrl = null;
                                        if (!empty($m->photo)) {
                                            if (str_starts_with($m->photo, 'http') || str_starts_with($m->photo, 'data:')) {
                                                $photoUrl = $m->photo;
                                            } else {
                                                $photoUrl = asset('storage/' . ltrim($m->photo, '/'));
                                            }
                                        }
                                    @endphp
                                    @if($photoUrl)
                                        <img src="{{ $photoUrl }}" alt="{{ $m->name }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="{{ asset('images/avatar-default.svg') }}" alt="Avatar" class="w-full h-full">
                                    @endif
                                </div>
                                <div>
                                    <div class="font-medium">{{ $m->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $m->position }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-sm text-gray-500">Belum ada anggota.</div>
                @endif
            </div>
        </div>

        {{-- Lainnya --}}
        @if(!empty($groups['Lainnya']))
            <div class="mt-6 bg-white rounded-xl shadow p-4">
                <h3 class="font-semibold mb-3">Lainnya</h3>
                <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($groups['Lainnya'] as $m)
                        <li class="flex items-center p-2">
                            <div class="w-10 h-10 rounded-full overflow-hidden mr-3">
                                @php
                                    $photoUrl = null;
                                    if (!empty($m->thumb)) {
                                        $photoUrl = str_starts_with($m->thumb, 'http') || str_starts_with($m->thumb, 'data:') ? $m->thumb : asset('storage/' . ltrim($m->thumb, '/'));
                                    } elseif (!empty($m->photo)) {
                                        $photoUrl = str_starts_with($m->photo, 'http') || str_starts_with($m->photo, 'data:') ? $m->photo : asset('storage/' . ltrim($m->photo, '/'));
                                    }
                                @endphp
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="{{ $m->name }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset('images/avatar-default.svg') }}" alt="Avatar" class="w-full h-full">
                                @endif
                            </div>
                            <div>
                                <div class="font-medium">{{ $m->name }}</div>
                                <div class="text-xs text-gray-500">{{ $m->position }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>
@endsection
