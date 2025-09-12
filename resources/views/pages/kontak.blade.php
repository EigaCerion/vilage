<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="antialiased bg-gray-50">
    
    {{-- Navbar --}}
    @include('partials.navbar')

    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    @include('partials.footer')

</body>
</html>
