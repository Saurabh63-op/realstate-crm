<!DOCTYPE html>
<html lang="en" x-data="{ 
    theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') 
}" :data-theme="theme" x-init="$watch('theme', val => localStorage.setItem('theme', val))">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Builder Console') · Real Estate CRM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: {
      builder: { 50:'#faf5ff',100:'#f3e8ff',500:'#a855f7',600:'#9333ea',700:'#7e22ce',900:'#581c87' },
      agent:   { 50:'#f0fdfa',100:'#ccfbf1',500:'#14b8a6',600:'#0d9488',700:'#0f766e',900:'#134e4a' },
    } } } }
  </script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex builder-layout">
  <aside class="w-64 bg-white border-r border-gray-200 flex flex-col sidebar-bg">
    <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="w-9 h-9 rounded-lg bg-builder-600 flex items-center justify-center text-white font-bold animate-fade-in hover-pulse cursor-pointer">RC</div>
        <div>
          <div class="font-bold text-gray-900">RealCRM</div>
          <div class="text-xs text-builder-600 font-medium">Builder Console</div>
        </div>
      </div>
      <button @click="theme = theme === 'dark' ? 'light' : 'dark'" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
        <svg x-show="theme === 'light'" class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        <svg x-show="theme === 'dark'" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
      </button>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <a href="/builder/dashboard" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/dashboard','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
              <span>Dashboard</span>
            </a>
            <a href="/builder/leads" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/leads','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM3 21v-1a7 7 0 0114 0v1"/></svg>
              <span>Leads</span>
            </a>
            <a href="/builder/properties" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/properties','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
              <span>Properties</span>
            </a>
            <a href="/builder/site-visits" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/site-visits','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
              <span>Site Visits</span>
            </a>
            <a href="/builder/agents" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/agents','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8zM23 20v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
              <span>Agents</span>
            </a>
            <a href="/builder/payments" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/payments','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/></svg>
              <span>Payments</span>
            </a>
            <a href="/builder/commissions" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/commissions','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2"/></svg>
              <span>Commissions</span>
            </a>
            <a href="/builder/documents" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/documents','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
              <span>Documents</span>
            </a>
            <a href="/builder/reports" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/reports','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
              <span>Reports</span>
            </a>
            <a href="/builder/settings" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/builder/settings','/').'*') ? 'bg-builder-50 text-builder-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
              <span>Settings</span>
            </a>
    </nav>
    <form method="POST" action="/logout" class="px-3 py-3 border-t border-gray-200">
      @csrf
      <button class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Logout
      </button>
    </form>
  </aside>

  <main class="flex-1 flex flex-col">
    <header class="h-16 bg-white border-b border-gray-200 px-6 flex items-center justify-between">
      <h1 class="text-lg font-semibold text-gray-900">@yield('page_title','Dashboard')</h1>
      <div class="flex items-center gap-3">
        
        <div class="w-9 h-9 rounded-full bg-builder-100 text-builder-700 flex items-center justify-center font-semibold text-sm" title="{{ auth()->user()->name }}">{{ auth()->user()->initials() }}</div>
      </div>
    </header>

    <div class="flex-1 p-6">
      @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">{{ session('success') }}</div>
      @endif
      @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
          @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
      @endif
      @yield('content')
    </div>
  </main>
    <!-- CRM_VERSION_V2_LUXURY_BUILDER -->
</body>
</html>
