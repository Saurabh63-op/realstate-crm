<!DOCTYPE html>
<html lang="en" x-data="{
    theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
    sidebar: false
}" :data-theme="theme" x-init="$watch('theme', val => localStorage.setItem('theme', val))">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#6d28d9">
  <title>@yield('title','Builder Console') · Real Estate CRM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  @include('layouts.partials.tailwind-config')
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @stack('head')
</head>
<body class="min-h-screen flex builder-layout">
  @php
    $nav = [
      ['group' => 'Overview', 'items' => [
        ['label' => 'Dashboard', 'href' => '/builder/dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
        ['label' => 'Reports', 'href' => '/builder/reports', 'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z'],
      ]],
      ['group' => 'Sales', 'items' => [
        ['label' => 'Leads', 'href' => '/builder/leads', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM3 21v-1a7 7 0 0114 0v1'],
        ['label' => 'Site Visits', 'href' => '/builder/site-visits', 'icon' => 'M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'],
        ['label' => 'Agents', 'href' => '/builder/agents', 'icon' => 'M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8zM23 20v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75'],
      ]],
      ['group' => 'Inventory', 'items' => [
        ['label' => 'Properties', 'href' => '/builder/properties', 'icon' => 'M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z'],
        ['label' => 'Documents', 'href' => '/builder/documents', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z'],
      ]],
      ['group' => 'Finance', 'items' => [
        ['label' => 'Payments', 'href' => '/builder/payments', 'icon' => 'M3 10h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z'],
        ['label' => 'Commissions', 'href' => '/builder/commissions', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2'],
      ]],
      ['group' => 'System', 'items' => [
        ['label' => 'Settings', 'href' => '/builder/settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
      ]],
    ];
  @endphp

  @include('layouts.partials.sidebar', ['nav' => $nav, 'consoleLabel' => 'Builder Console'])

  <div x-show="sidebar" x-transition.opacity @click="sidebar = false" class="fixed inset-0 bg-black/40 z-40 lg:hidden" style="display:none"></div>

  <main class="flex-1 flex flex-col min-w-0">
    @include('layouts.partials.header', ['quickAction' => null])

    <div class="flex-1 px-4 sm:px-6 py-6 max-w-[1600px] w-full mx-auto">
      @include('layouts.partials.flash')
      @yield('content')
    </div>
  </main>
</body>
</html>
