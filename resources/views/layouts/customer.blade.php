<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .customer-gradient { background: linear-gradient(135deg, #1e40af 0%, #3730a3 100%); }
        .card { background: white; border-radius: 1.5rem; border: 1px solid #f1f5f9; }
        .btn-customer { background: #3730a3; color: white; border-radius: 1rem; font-weight: 700; transition: all 0.3s; }
        .btn-customer:hover { background: #1e40af; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(55, 48, 163, 0.2); }
    </style>
</head>
<body class="text-gray-900">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <div class="w-full md:w-72 customer-gradient text-white p-6 flex flex-col">
            <div class="flex items-center gap-3 mb-10">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center font-black text-xl">RC</div>
                <h1 class="text-xl font-black tracking-tighter">RealCRM <span class="text-[10px] font-bold opacity-60 block uppercase -mt-1 tracking-widest">Customer Portal</span></h1>
            </div>
            
            <nav class="flex-1 space-y-2">
                <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 p-4 rounded-2xl {{ request()->routeIs('customer.dashboard') ? 'bg-white/20 font-bold' : 'hover:bg-white/10 opacity-70 hover:opacity-100' }} transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    My Booking
                </a>
                <a href="{{ route('customer.ledger') }}" class="flex items-center gap-3 p-4 rounded-2xl {{ request()->routeIs('customer.ledger') ? 'bg-white/20 font-bold' : 'hover:bg-white/10 opacity-70 hover:opacity-100' }} transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Payment History
                </a>
                <a href="#" class="flex items-center gap-3 p-4 rounded-2xl hover:bg-white/10 opacity-70 hover:opacity-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
                    Documents
                </a>
                <a href="#" class="flex items-center gap-3 p-4 rounded-2xl hover:bg-white/10 opacity-70 hover:opacity-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-18 0 4 4 0 0118 0z"/></svg>
                    Support Tickets
                </a>
            </nav>

            <div class="mt-auto pt-10">
                <div class="p-4 bg-white/10 rounded-2xl text-center">
                    <p class="text-[10px] font-bold uppercase opacity-60 mb-2">Need Assistance?</p>
                    <a href="tel:+919876543210" class="text-sm font-black">+91 98765 43210</a>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button class="w-full p-4 text-left text-xs font-bold opacity-60 hover:opacity-100 transition-all">Logout</button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-10">
            <header class="flex items-center justify-between mb-10">
                <div>
                    <h2 class="text-3xl font-black text-gray-900">Welcome, {{ auth()->user()->name }}</h2>
                    <p class="text-gray-500 font-medium">Manage your dream property and payments</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center font-bold text-indigo-600 border border-indigo-50">
                    {{ auth()->user()->initials() }}
                </div>
            </header>

            @yield('content')
        </main>
    </div>
</body>
</html>
