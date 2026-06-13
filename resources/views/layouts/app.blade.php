<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <!-- @fluxAppearance -->
    @stack('scripts')
</head>

<body>
    <livewire:header-component />
    <main class=" bg-[#F8F9FF] ">
        {{ $slot }}
    </main>
    <livewire:footer-component />
    @livewireScripts
    <!-- @fluxAppearance -->
</body>

</html>