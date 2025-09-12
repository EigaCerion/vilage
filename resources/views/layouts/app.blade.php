<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.head')
</head>

<body class="antialiased bg-gray-50">

    {{-- Navbar --}}
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Script --}}
    @include('partials.script')
    @stack('scripts')
</body>

</html>
