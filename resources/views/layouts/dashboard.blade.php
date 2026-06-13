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

  <div class="flex flex-row gap-8">

    <!-- Sidebar -->
    <livewire:sidebar-component />
    <!-- Main Content -->
    {{ $slot}}
  </div>
  @livewireScripts
</body>

</html>