<!DOCTYPE html>
<html lang="en" x-data="{
    theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
    sidebar: false
}" :data-theme="theme" x-init="$watch('theme', val => localStorage.setItem('theme', val))">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#0d9488">
  <title>@yield('title','Agent Console') · Real Estate CRM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  @include('layouts.partials.tailwind-config')
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @stack('head')
</head>
<body class="min-h-screen flex agent-layout">
  @php
    $nav = [
      ['group' => 'Overview', 'items' => [
        ['label' => 'Dashboard', 'href' => '/agent/dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
        ['label' => 'My Performance', 'href' => '/agent/performance', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
      ]],
      ['group' => 'Pipeline', 'items' => [
        ['label' => 'Leads', 'href' => '/agent/leads', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM3 21v-1a7 7 0 0114 0v1'],
        ['label' => 'Follow-ups', 'href' => '/agent/followups', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
        ['label' => 'Site Visits', 'href' => '/agent/site-visits', 'icon' => 'M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'],
        ['label' => 'Deals', 'href' => '/agent/deals', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
      ]],
      ['group' => 'Inventory', 'items' => [
        ['label' => 'Properties', 'href' => '/agent/properties', 'icon' => 'M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z'],
        ['label' => 'Documents', 'href' => '/agent/documents', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z'],
      ]],
      ['group' => 'Finance', 'items' => [
        ['label' => 'Payments & Ledger', 'href' => '/agent/payments', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
      ]],
    ];
  @endphp

  @include('layouts.partials.sidebar', ['nav' => $nav, 'consoleLabel' => 'Agent Console'])

  <div x-show="sidebar" x-transition.opacity @click="sidebar = false" class="fixed inset-0 bg-black/40 z-40 lg:hidden" style="display:none"></div>

  <main class="flex-1 flex flex-col min-w-0">
    @include('layouts.partials.header', ['quickAction' => ['href' => '/agent/leads/create', 'label' => 'Add Lead', 'class' => 'btn-agent']])

    <div class="flex-1 px-4 sm:px-6 py-6 max-w-[1600px] w-full mx-auto">
      @include('layouts.partials.flash')
      @yield('content')
    </div>
  </main>

  {{-- AI Assistant bubble --}}
  <div x-data="{ open: false }" class="fixed bottom-6 right-6 z-50 no-print">
    <div x-show="open" x-transition x-cloak class="absolute bottom-[4.5rem] right-0 w-[20rem] card overflow-hidden" style="display:none">
      <div class="px-4 py-3.5 text-white" style="background: linear-gradient(135deg,#0d9488,#0ea5e9)">
        <div class="font-bold text-sm">RealCRM Assistant</div>
        <div class="text-[10px] uppercase tracking-widest opacity-80 font-semibold">Online</div>
      </div>
      <div class="p-4 h-56 overflow-y-auto space-y-3 text-xs bg-gray-50">
        <div class="bg-white p-3 rounded-2xl rounded-tl-sm mr-8 border border-gray-100 shadow-sm leading-relaxed">
          Hi! I can help you find leads, check property availability, or draft messages.
        </div>
      </div>
      <div class="p-3 border-t border-gray-100 flex gap-2">
        <input type="text" placeholder="Type your query..." class="input text-xs">
        <button class="btn btn-agent btn-sm" aria-label="Send">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
      </div>
    </div>
    <button @click="open = !open" class="w-13 h-13 rounded-full text-white shadow-lg flex items-center justify-center hover:scale-105 transition-transform" style="width:3.25rem;height:3.25rem;background:linear-gradient(135deg,#0d9488,#0ea5e9)" aria-label="Toggle assistant">
      <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
      <svg x-show="open" style="display:none" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
  </div>
</body>
</html>
