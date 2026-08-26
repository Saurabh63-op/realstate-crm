<!DOCTYPE html>
<html lang="en" x-data="{ 
    theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') 
}" :data-theme="theme" x-init="$watch('theme', val => localStorage.setItem('theme', val))">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Agent Console') · RealEstate CRM</title>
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
<body class="min-h-screen flex agent-layout font-sans antialiased selection:bg-teal-500/30 selection:text-teal-300">

  <!-- Sidebar Navigation -->
  <aside class="w-64 cinematic-sidebar flex flex-col z-20 sticky top-0 h-screen">
    <!-- Brand Header -->
    <div class="px-6 py-5 border-b border-gray-200 dark:border-white/10 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="relative group">
          <div class="absolute -inset-0.5 bg-gradient-to-r from-teal-500 to-emerald-500 rounded-xl blur opacity-75 group-hover:opacity-100 transition duration-300"></div>
          <div class="relative w-10 h-10 rounded-xl bg-teal-600 text-white font-black text-lg tracking-wider font-display shadow-lg flex items-center justify-center">
            RC
          </div>
        </div>
        <div>
          <div class="font-extrabold text-gray-900 dark:text-white font-display text-base tracking-tight flex items-center gap-1.5">
            RealCRM <span class="w-2 h-2 rounded-full bg-teal-500 animate-ping"></span>
          </div>
          <div class="text-[11px] text-teal-600 dark:text-teal-400 font-bold tracking-wide uppercase">Agent Workspace</div>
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

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto">
      <div class="px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-gray-400 dark:text-slate-400">Agent Suite</div>

      <a href="/agent/dashboard" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/dashboard','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
        <span>Dashboard</span>
      </a>

      <a href="/agent/leads" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/leads','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM3 21v-1a7 7 0 0114 0v1"/></svg>
        <span>Active Leads</span>
      </a>

      <a href="/agent/properties" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/properties','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
        <span>Properties Catalogue</span>
      </a>

      <a href="/agent/site-visits" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/site-visits','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
        <span>Site Visits Schedule</span>
      </a>

      <a href="/agent/followups" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/followups','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        <span>Follow-ups</span>
      </a>

      <div class="pt-3 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-widest text-gray-400 dark:text-slate-400">Deals & Finance</div>

      <a href="/agent/deals" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/deals','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        <span>Deals Pipeline</span>
      </a>

      <a href="/agent/payments" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/payments','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>Ledger & Commissions</span>
      </a>

      <a href="/agent/documents" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/documents','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
        <span>Documents</span>
      </a>

      <a href="/agent/performance" class="sidebar-link group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->is(trim('/agent/performance','/').'*') ? 'bg-teal-50 dark:bg-teal-600/20 text-teal-700 dark:text-teal-300 border border-teal-200 dark:border-teal-500/30' : 'text-gray-600 dark:text-slate-400 hover:text-teal-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        <span>My Performance</span>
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
        <h1 class="text-xl font-extrabold text-gray-900 dark:text-white font-display tracking-tight">@yield('page_title','Dashboard')</h1>
        <p class="text-xs text-gray-500 dark:text-slate-400 font-medium">RealEstate CRM Agent Operations</p>
      </div>

      <div class="flex items-center gap-4">
        <!-- Quick Action Add Lead -->
        <a href="/agent/leads/create" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 text-white font-bold text-xs flex items-center gap-2 shadow-md hover:scale-105 active:scale-95 transition-all">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
          Add Lead
        </a>

        <!-- User Profile Avatar -->
        <div class="flex items-center gap-3 pl-3 border-l border-gray-200 dark:border-white/10">
          <div class="text-right hidden sm:block">
            <div class="text-sm font-extrabold text-gray-900 dark:text-white leading-none">{{ auth()->user()->name }}</div>
            <div class="text-[11px] text-teal-600 dark:text-teal-400 font-bold uppercase tracking-wider mt-0.5">Verified Agent</div>
          </div>
          <div class="relative group cursor-pointer">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-teal-600 to-emerald-600 text-white flex items-center justify-center font-bold text-sm shadow-md border border-white/20 group-hover:scale-105 transition-transform" title="{{ auth()->user()->name }}">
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
        <div class="p-4 rounded-xl bg-teal-50 dark:bg-teal-500/10 border border-teal-200 dark:border-teal-500/30 text-teal-700 dark:text-teal-300 text-sm font-semibold flex items-center gap-3 shadow-sm">
          <svg class="w-5 h-5 text-teal-600 dark:text-teal-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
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

  <!-- AI Chatbot Widget -->
  <div x-data="{ open: false }" class="fixed bottom-8 right-8 z-50">
    <button @click="open = !open" class="relative group w-14 h-14 bg-gradient-to-tr from-teal-600 to-emerald-500 text-white rounded-2xl shadow-xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all duration-300">
      <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
      <svg x-show="open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    
    <div x-show="open" x-transition class="absolute bottom-20 right-0 w-88 md:w-96 cinematic-glass rounded-3xl shadow-2xl overflow-hidden z-50">
      <div class="bg-gradient-to-r from-teal-600 to-emerald-600 p-4 text-white flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center text-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <div>
            <div class="font-extrabold font-display text-sm">RealCRM AI Assistant</div>
            <div class="text-[9px] opacity-80 uppercase tracking-widest font-bold">Active Intelligence</div>
          </div>
        </div>
      </div>
      <div class="p-4 h-64 overflow-y-auto space-y-3 text-xs bg-gray-50 dark:bg-slate-950/60 custom-scrollbar">
        <div class="p-3 rounded-2xl rounded-tl-none mr-8 card text-gray-800 dark:text-slate-200">
          Greetings! I am your AI sales assistant. I can match leads to units, draft follow-up messages, or inspect logs. How can I help today?
        </div>
      </div>
      <div class="p-3 border-t border-gray-200 dark:border-white/10 flex gap-2 bg-white dark:bg-slate-900">
        <input type="text" placeholder="Ask AI assistant..." class="flex-1 text-xs border border-gray-200 dark:border-white/10 rounded-xl px-3 py-2 text-gray-900 dark:text-white">
        <button class="px-3.5 py-2 bg-teal-600 text-white rounded-xl font-bold shadow-sm hover:bg-teal-700 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg></button>
      </div>
    </div>
  </div>
</body>
</html>

l>
