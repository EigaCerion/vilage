<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.head')
    @livewireStyles
</head>

<body class="antialiased bg-gray-50">

    {{-- Navbar --}}
    @include('partials.navbar')

    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @include('partials.footer')
    @livewireScripts
    @stack('scripts')
</body>
</html>
