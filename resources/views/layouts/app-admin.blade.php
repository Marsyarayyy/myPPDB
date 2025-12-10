<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard — PPDB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F6F6] font-inter">
    <div class="min-h-screen flex">
        {{-- Sidebar Admin --}}
        @include('partials.sidebar-admin')

        <div class="flex-1 relative">
            {{-- Navbar Admin --}}
            @include('partials.navbar-admin')

            <main class="p-8 pt-32">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
