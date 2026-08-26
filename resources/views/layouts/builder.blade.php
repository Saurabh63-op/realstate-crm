<!DOCTYPE html>
<html lang="en" x-data="{ 
    theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') 
}" :data-theme="theme" x-init="$watch('theme', val => localStorage.setItem('theme', val))">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Builder Console') · RealEstate CRM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: ['class', '[data-theme="dark"]'],
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            display: ['"Outfit"', 'sans-serif'],
          },
          colors: {
            builder: { 50:'#faf5ff',100:'#f3e8ff',500:'#a855f7',600:'#9333ea',700:'#7e22ce',900:'#581c87' },
            agent:   { 50:'#f0fdfa',100:'#ccfbf1',500:'#14b8a6',600:'#0d9488',700:'#0f766e',900:'#134e4a' },
          }
        }
      }
    }
  </script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen flex builder-layout font-sans antialiased selection:bg-purple-500/30 selection:text-purple-300">

  <!-- Sidebar -->
  <aside class="w-64 cinematic-sidebar flex flex-col z-20 sticky top-0 h-screen">
    <!-- Brand Header -->
    <div class="px-6 py-5 border-b border-gray-200 dark:border-white/10 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="relative group">
          <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl blur opacity-70 group-hover:opacity-100 transition duration-300"></div>
          <div class="relative w-10 h-10 rounded-xl bg-purple-600 text-white font-black text-lg tracking-wider font-display shadow-lg flex items-center justify-center">
            RC
          </div>
        </div>
        <div>
          <div class="font-extrabold text-gray-900 dark:text-white font-display text-base tracking-tight flex items-center gap-1.5">
            RealCRM <span class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></span>
          </div>
          <div class="text-[11px] text-purple-600 dark:text-purple-400 font-bold tracking-wide uppercase">Builder Executive</div>
        </div>
      </div>

      <!-- Theme Switcher Button -->
      <button @click="theme = theme === 'dark' ? 'light' : 'dark'" 
              class="p-2 rounded-xl bg-gray-100 dark:bg-white/5 hover:bg-gray-200 dark:hover:bg-white/10 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-slate-300 transition-all hover:scale-105 active:scale-95" 
              title="Toggle Theme Mode">
        <svg x-show="theme === 'light'" class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        <svg x-show="theme === 'dark'" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
      </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto">
      <div class="px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-gray-400 dark:text-slate-400">Executive Overview</div>

      <a href="/builder/dashboard" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/dashboard','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
        <span>Dashboard</span>
      </a>

      <a href="/builder/leads" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/leads','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM3 21v-1a7 7 0 0114 0v1"/></svg>
        <span>Lead Engine</span>
      </a>

      <a href="/builder/properties" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/properties','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
        <span>Properties</span>
      </a>

      <a href="/builder/site-visits" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/site-visits','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
        <span>Site Visits</span>
      </a>

      <div class="pt-3 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-gray-400 dark:text-slate-400">Management & Network</div>

      <a href="/builder/agents" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/agents','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 12a4 4 0 100-8 4 4 0 000 8zM23 20v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        <span>Agent Network</span>
      </a>

      <a href="/builder/payments" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/payments','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/></svg>
        <span>Payments & Ledgers</span>
      </a>

      <a href="/builder/commissions" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/commissions','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2"/></svg>
        <span>Commissions</span>
      </a>

      <a href="/builder/documents" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/documents','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
        <span>Documents Vault</span>
      </a>

      <a href="/builder/reports" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/reports','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055zM20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
        <span>Analytics & Reports</span>
      </a>

      <a href="/builder/settings" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/builder/settings','/').'*') ? 'bg-purple-50 dark:bg-purple-600/20 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-purple-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span>Settings</span>
      </a>
    </nav>

    <!-- Logout Area -->
    <form method="POST" action="/logout" class="p-3 border-t border-gray-200 dark:border-white/10">
      @csrf
      <button class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-gray-600 dark:text-slate-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Sign Out
      </button>
    </form>
  </aside>

  <!-- Main Content Wrapper -->
  <main class="flex-1 flex flex-col min-w-0 z-10">
    <!-- Top Header -->
    <header class="h-20 cinematic-glass-header px-8 flex items-center justify-between sticky top-0 z-30">
      <div>
        <h1 class="text-xl font-extrabold text-gray-900 dark:text-white font-display tracking-tight">@yield('page_title','Executive Dashboard')</h1>
        <p class="text-xs text-gray-500 dark:text-slate-400 font-medium">RealEstate CRM Executive Management Suite</p>
      </div>

      <div class="flex items-center gap-4">
        <!-- Live Status Pill -->
        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-purple-50 dark:bg-purple-500/10 border border-purple-200 dark:border-purple-500/30 text-purple-700 dark:text-purple-300 text-xs font-semibold">
          <span class="w-2 h-2 rounded-full bg-purple-500 animate-ping"></span>
          Live Sync Active
        </div>

        <!-- User Profile Badge -->
        <div class="flex items-center gap-3 pl-3 border-l border-gray-200 dark:border-white/10">
          <div class="text-right hidden sm:block">
            <div class="text-sm font-extrabold text-gray-900 dark:text-white leading-none">{{ auth()->user()->name }}</div>
            <div class="text-[11px] text-purple-600 dark:text-purple-400 font-bold uppercase tracking-wider mt-0.5">Builder Admin</div>
          </div>
          <div class="relative group cursor-pointer">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow-md border border-white/20 group-hover:scale-105 transition-transform" title="{{ auth()->user()->name }}">
              {{ auth()->user()->initials() }}
            </div>
            <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 border-2 border-white dark:border-[#0b0f19] rounded-full"></span>
          </div>
        </div>
      </div>
    </header>

    <!-- Page Content Container -->
    <div class="flex-1 p-6 md:p-8 space-y-6 overflow-y-auto">
      @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-300 text-sm font-semibold flex items-center gap-3 shadow-sm">
          <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          {{ session('success') }}
        </div>
      @endif
      @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/30 text-rose-700 dark:text-rose-300 text-sm font-semibold shadow-sm">
          @foreach($errors->all() as $e)<div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>{{ $e }}</div>@endforeach
        </div>
      @endif

      @yield('content')
    </div>
  </main>
</body>
</html>


  <!-- CRM_VERSION_V2_LUXURY_BUILDER -->
</body>
</html>

