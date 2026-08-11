<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal - @yield('title', 'Dashboard')</title>
    <meta name="theme-color" content="#4338ca">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { --brand: #4338ca; --brand-soft: #eef2ff; --accent: #6366f1; }
        .customer-gradient { background: linear-gradient(160deg, #312e81 0%, #4338ca 55%, #6366f1 100%); }
        .customer-nav-link { border-radius: 1rem; color: rgba(255,255,255,.72); transition: background-color .2s, color .2s; }
        .customer-nav-link:hover { background: rgba(255,255,255,.1); color: #fff; }
        .customer-nav-link.is-active { background: rgba(255,255,255,.18); color: #fff; font-weight: 600; }
        .btn-customer { background: #4338ca; color: #fff; border-radius: .875rem; font-weight: 600; }
        .btn-customer:hover { background: #3730a3; }
    </style>
</head>
<body class="text-gray-900">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <div class="w-full md:w-72 md:min-h-screen customer-gradient text-white p-6 flex flex-col">
            <div class="flex items-center gap-3 mb-10">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center font-black text-xl">RC</div>
                <h1 class="text-lg font-extrabold tracking-tight">RealCRM <span class="text-[10px] font-semibold opacity-70 block uppercase -mt-0.5 tracking-widest">Customer Portal</span></h1>
            </div>
            
            <nav class="flex-1 space-y-2">
                <a href="{{ route('customer.dashboard') }}" class="customer-nav-link flex items-center gap-3 px-4 py-3 text-sm {{ request()->routeIs('customer.dashboard') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    My Booking
                </a>
                <a href="{{ route('customer.ledger') }}" class="customer-nav-link flex items-center gap-3 px-4 py-3 text-sm {{ request()->routeIs('customer.ledger') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Payment History
                </a>
                <a href="#" class="customer-nav-link flex items-center gap-3 px-4 py-3 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
                    Documents
                </a>
                <a href="#" class="customer-nav-link flex items-center gap-3 px-4 py-3 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-18 0 4 4 0 0118 0z"/></svg>
                    Support Tickets
                </a>
            </nav>

            <div class="mt-auto pt-10">
                <div class="p-4 bg-white/10 border border-white/15 rounded-2xl text-center">
                    <p class="text-[10px] font-semibold uppercase tracking-widest opacity-70 mb-1.5">Need assistance?</p>
                    <a href="tel:+919876543210" class="text-sm font-bold">+91 98765 43210</a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button class="customer-nav-link w-full px-4 py-3 text-left text-sm">Sign out</button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-10">
            <header class="flex items-center justify-between gap-4 mb-8">
                <div class="min-w-0">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 truncate">Welcome, {{ auth()->user()->name }}</h2>
                    <p class="text-sm text-gray-500">Manage your property and payments</p>
                </div>
                <div class="avatar-chip w-11 h-11 text-sm shrink-0">
                    {{ auth()->user()->initials() }}
                </div>
            </header>

            @yield('content')
        </main>
    </div>
</body>
</html>
