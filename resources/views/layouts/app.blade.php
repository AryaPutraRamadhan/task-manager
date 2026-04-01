<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: true }"
      x-bind:class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title', 'Dashboard')</title>

    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="app-shell text-gray-900 dark:text-gray-100 font-sans antialiased">

    <div class="app-frame flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        @include('layouts.partials.sidebar')

        <div class="flex-1 flex flex-col overflow-hidden">
            {{-- Navbar --}}
            @include('layouts.partials.navbar')

            {{-- Main Content --}}
            <main class="flex-1 overflow-y-auto p-6">
                {{-- Toast Notification --}}
                @include('components.toast')

                @yield('content')
            </main>

            @include('layouts.partials.footer')
        </div>
    </div>

</body>
</html>
