@props([
  'title' => config('app.name'),
  'description' => null,
  'canonical' => url()->current(),
  'image' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ $title }}</title>

  @if ($description)
    <meta name="description" content="{{ $description }}">
  @endif

  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <link rel="canonical" href="{{ $canonical }}">

  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">
  <meta property="og:title" content="{{ $title }}">
  @if ($description)
    <meta property="og:description" content="{{ $description }}">
  @endif
  <meta property="og:url" content="{{ $canonical }}">
  <meta property="og:site_name" content="{{ config('app.name') }}">
  @if ($image)
    <meta property="og:image" content="{{ $image }}">
  @endif

  <meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
  <meta name="twitter:title" content="{{ $title }}">
  @if ($description)
    <meta name="twitter:description" content="{{ $description }}">
  @endif
  @if ($image)
    <meta name="twitter:image" content="{{ $image }}">
  @endif

  {{ $head ?? '' }}

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  @livewireStyles
</head>

<body class="antialiased">
  {{ $slot }}

  @livewireScripts
</body>

</html>
