@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="h-[70vh] flex items-center justify-center bg-blue-700 text-white">
        <div class="text-center">
            <h1 class="text-5xl font-bold">Selamat Datang</h1>
            <p class="mt-4 text-lg">Website Resmi Pemerintah Desa</p>
        </div>
    </section>

    <!-- Tentang Desa -->
    <section class="py-16 container mx-auto text-center">
        <h2 class="text-2xl font-semibold mb-6">Tentang Desa</h2>
        <p class="max-w-2xl mx-auto text-gray-600">
            Desa kami adalah desa yang berkembang dengan potensi sumber daya alam, budaya, dan masyarakat yang ramah.
        </p>
    </section>
@endsection
