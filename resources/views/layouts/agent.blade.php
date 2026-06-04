<!DOCTYPE html>
<html lang="en" x-data="{ 
    theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') 
}" :data-theme="theme" x-init="$watch('theme', val => localStorage.setItem('theme', val))">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Agent Console') · Real Estate CRM</title>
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
<body class="bg-gray-50 min-h-screen flex agent-layout">
  <aside class="w-64 bg-white border-r border-gray-200 flex flex-col sidebar-bg">
    <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="w-9 h-9 rounded-lg bg-agent-600 flex items-center justify-center text-white font-bold animate-fade-in hover-pulse cursor-pointer">RC</div>
        <div>
          <div class="font-bold text-gray-900">RealCRM</div>
          <div class="text-xs text-agent-600 font-medium">Agent Console</div>
        </div>
      </div>
      <button @click="theme = theme === 'dark' ? 'light' : 'dark'" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
        <svg x-show="theme === 'light'" class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        <svg x-show="theme === 'dark'" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
      </button>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <a href="/agent/dashboard" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/dashboard','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
              <span>Dashboard</span>
            </a>
            <a href="/agent/leads" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/leads','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM3 21v-1a7 7 0 0114 0v1"/></svg>
              <span>Leads</span>
            </a>
            <a href="/agent/properties" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/properties','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
              <span>Properties</span>
            </a>
            <a href="/agent/site-visits" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/site-visits','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
              <span>Site Visits</span>
            </a>
            <a href="/agent/followups" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/followups','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
              <span>Follow-ups</span>
            </a>
            <a href="/agent/deals" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/deals','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
              <span>Deals</span>
            </a>
            <a href="/agent/payments" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/payments','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              <span>Payments & Ledger</span>
            </a>
            <a href="/agent/documents" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/documents','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
              <span>Documents</span>
            </a>
            <a href="/agent/performance" class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->is(trim('/agent/performance','/').'*') ? 'bg-agent-50 text-agent-700 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
              <span>My Performance</span>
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
        <a href="/agent/leads/create" class="btn btn-agent"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>Add Lead</a>
        <div class="w-9 h-9 rounded-full bg-agent-100 text-agent-700 flex items-center justify-center font-semibold text-sm" title="{{ auth()->user()->name }}">{{ auth()->user()->initials() }}</div>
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
    {{-- AI Chatbot Bubble --}}
    <div x-data="{ open: false }" class="fixed bottom-8 right-8 z-50">
        <button @click="open = !open" class="w-14 h-14 bg-agent-600 text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-110 transition-transform">
            <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            <svg x-show="open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        
        <div x-show="open" x-transition class="absolute bottom-20 right-0 w-80 bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden">
            <div class="bg-agent-600 p-4 text-white">
                <div class="font-bold">RealCRM AI Assistant</div>
                <div class="text-[10px] opacity-70 uppercase tracking-widest font-black">Online · Powered by AI</div>
            </div>
            <div class="p-4 h-64 overflow-y-auto space-y-4 text-xs bg-gray-50/50">
                <div class="bg-white p-3 rounded-2xl rounded-tl-none mr-10 shadow-sm border border-gray-100">Hi! I am your AI assistant. I can help you find leads, check property availability, or draft messages. How can I help today?</div>
            </div>
            <div class="p-4 border-t border-gray-100 flex gap-2 bg-white">
                <input type="text" placeholder="Type your query..." class="flex-1 text-xs border-0 bg-gray-50 rounded-xl focus:ring-0">
                <button class="p-2 bg-agent-600 text-white rounded-xl shadow-lg shadow-agent-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg></button>
            </div>
        </div>
    </div>
    <!-- CRM_VERSION_V2_LUXURY -->
</body>
</html>
