<!DOCTYPE html>
<html lang="en" x-data="{ 
    theme: localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') 
}" :data-theme="theme" x-init="$watch('theme', val => localStorage.setItem('theme', val))">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal - @yield('title', 'Dashboard') · RealEstate CRM</title>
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
            }
          }
        }
      }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen font-sans antialiased selection:bg-blue-500/30 selection:text-blue-300">
    <div class="min-h-screen flex flex-col md:flex-row relative z-10">
        <!-- Sidebar -->
        <div class="w-full md:w-80 cinematic-sidebar p-6 flex flex-col justify-between border-r border-gray-200 dark:border-white/10 sticky top-0 md:h-screen">
            <div>
                <div class="flex items-center gap-3.5 mb-10 pb-6 border-b border-gray-200 dark:border-white/10 justify-between">
                    <div class="flex items-center gap-3">
                        <div class="relative group">
                            <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl blur opacity-75 group-hover:opacity-100 transition duration-300"></div>
                            <div class="relative w-11 h-11 bg-blue-600 text-white rounded-xl flex items-center justify-center font-black text-xl font-display shadow-lg">
                                RC
                            </div>
                        </div>
                        <div>
                            <h1 class="text-xl font-extrabold font-display tracking-tight text-gray-900 dark:text-white flex items-center gap-2">
                                RealCRM
                                <span class="px-2 py-0.5 rounded-full bg-blue-50 dark:bg-blue-500/20 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-400/30 text-[9px] font-bold tracking-widest uppercase">VIP</span>
                            </h1>
                            <span class="text-xs text-blue-600 dark:text-blue-400 font-semibold uppercase tracking-wider block">Customer Portal</span>
                        </div>
                    </div>

                    <!-- Theme Switcher Button -->
                    <button @click="theme = theme === 'dark' ? 'light' : 'dark'" 
                            class="p-2 rounded-xl bg-gray-100 dark:bg-white/5 hover:bg-gray-200 dark:hover:bg-white/10 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-slate-300 transition-all" 
                            title="Toggle Theme Mode">
                        <svg x-show="theme === 'light'" class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="theme === 'dark'" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3.5 p-3.5 rounded-2xl text-sm font-semibold transition-all {{ request()->routeIs('customer.dashboard') ? 'bg-blue-50 dark:bg-blue-600/20 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-500/30 font-bold' : 'text-gray-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        My Booking & Units
                    </a>
                    <a href="{{ route('customer.ledger') }}" class="flex items-center gap-3.5 p-3.5 rounded-2xl text-sm font-semibold transition-all {{ request()->routeIs('customer.ledger') ? 'bg-blue-50 dark:bg-blue-600/20 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-500/30 font-bold' : 'text-gray-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Payment Ledger
                    </a>
                    <a href="#" class="flex items-center gap-3.5 p-3.5 rounded-2xl text-sm font-semibold text-gray-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
                        Documents Vault
                    </a>
                    <a href="#" class="flex items-center gap-3.5 p-3.5 rounded-2xl text-sm font-semibold text-gray-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-18 0 4 4 0 0118 0z"/></svg>
                        Support Tickets
                    </a>
                </nav>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-white/10">
                <div class="p-4 rounded-2xl cinematic-glass border border-gray-200 dark:border-white/10 text-center">
                    <p class="text-[10px] font-extrabold uppercase text-blue-600 dark:text-blue-400 tracking-widest mb-1">Dedicated Support Hotline</p>
                    <a href="tel:+919876543210" class="text-base font-extrabold font-display text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-300 transition-colors">+91 98765 43210</a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button class="w-full py-3 px-4 rounded-xl border border-gray-200 dark:border-white/10 text-gray-600 dark:text-slate-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 text-xs font-bold transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            <header class="flex items-center justify-between mb-10 pb-6 border-b border-gray-200 dark:border-white/10">
                <div>
                    <h2 class="text-3xl font-extrabold font-display text-gray-900 dark:text-white tracking-tight">Welcome, {{ auth()->user()->name }}</h2>
                    <p class="text-sm text-gray-500 dark:text-slate-400 font-medium">Manage your property portfolio, payment schedules, and documents</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white shadow-md flex items-center justify-center font-black text-lg border border-white/20">
                    {{ auth()->user()->initials() }}
                </div>
            </header>

            @yield('content')
        </main>
    </div>
</body>
</html>


