<!DOCTYPE html>
<html lang="en" class="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login · RealEstate CRM Cinematic Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-[#070a11] text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-hidden font-sans selection:bg-purple-500/30 selection:text-purple-300">

  <!-- Ambient Cinematic Aurora Background Glow Orbs -->
  <div class="absolute -top-32 -left-32 w-[550px] h-[550px] bg-purple-600/15 rounded-full blur-[150px] pointer-events-none animate-pulse-glow"></div>
  <div class="absolute -bottom-32 -right-32 w-[550px] h-[550px] bg-teal-500/15 rounded-full blur-[150px] pointer-events-none animate-pulse-glow" style="animation-delay: 1.5s;"></div>
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-indigo-600/10 rounded-full blur-[160px] pointer-events-none"></div>

  <!-- Background Grid Pattern -->
  <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_50%,#000_70%,transparent_100%)] pointer-events-none"></div>

  <div class="w-full max-w-md relative z-10 animate-slide-up" x-data="{ email: '{{ old('email', 'builder@demo.com') }}' }">
    <!-- Brand Logo & Header -->
    <div class="text-center mb-8">
      <div class="relative inline-block group mb-4">
        <div class="absolute -inset-2 bg-gradient-to-r from-purple-600 via-indigo-600 to-teal-400 rounded-2xl blur-lg opacity-80 group-hover:opacity-100 transition duration-500"></div>
        <div class="relative w-16 h-16 rounded-2xl bg-slate-900 border border-white/20 flex items-center justify-center text-white font-extrabold text-2xl font-display shadow-2xl">
          RC
        </div>
      </div>
      <h1 class="text-3xl font-extrabold text-white font-display tracking-tight">RealEstate CRM</h1>
      <p class="text-xs text-purple-300 font-semibold tracking-wider uppercase mt-1">Enterprise Management Intelligence</p>
    </div>

    <!-- Login Glass Card -->
    <div class="cinematic-glass rounded-3xl p-8 border border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.6)] backdrop-blur-2xl">
      @if($errors->any())
      <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-semibold space-y-1 shadow-lg">
        @foreach($errors->all() as $e)<div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>{{ $e }}</div>@endforeach
      </div>
      @endif

      <form method="POST" action="/login" class="space-y-5">
        @csrf
        <div>
          <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Email Identity</label>
          <div class="relative">
            <input type="email" name="email" x-model="email" required
              class="w-full rounded-xl bg-slate-900/80 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-500/20 transition-all">
          </div>
        </div>

        <div>
          <div class="flex justify-between items-center mb-2">
            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider">Access Passcode</label>
          </div>
          <input type="password" name="password" value="password" required
            class="w-full rounded-xl bg-slate-900/80 border border-white/10 px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-500/20 transition-all">
        </div>

        <div class="flex items-center justify-between text-xs pt-1">
          <label class="flex items-center gap-2 text-slate-300 cursor-pointer select-none">
            <input type="checkbox" name="remember" class="rounded border-white/20 bg-slate-900 text-purple-600 focus:ring-0">
            <span>Keep session active</span>
          </label>
        </div>

        <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-purple-600 via-indigo-600 to-teal-500 text-white font-extrabold text-sm tracking-wide shadow-[0_0_30px_rgba(147,51,234,0.4)] hover:shadow-[0_0_40px_rgba(147,51,234,0.6)] hover:scale-[1.02] active:scale-95 transition-all duration-200 btn-shimmer">
          Sign In to Portal
        </button>
      </form>

      <!-- Quick Login Role Chips -->
      <div class="mt-8 pt-6 border-t border-white/10">
        <div class="text-[11px] font-extrabold uppercase tracking-widest text-slate-400 mb-3 text-center">Quick Demo Login</div>
        <div class="grid grid-cols-2 gap-2">
          <button type="button" @click="email = 'builder@demo.com'" class="p-2.5 rounded-xl bg-purple-500/10 border border-purple-500/30 hover:bg-purple-500/20 text-left transition-all group">
            <div class="text-xs font-bold text-purple-300 group-hover:text-white">Builder Portal</div>
            <div class="text-[10px] text-slate-400 font-mono truncate">builder@demo.com</div>
          </button>

          <button type="button" @click="email = 'agent@demo.com'" class="p-2.5 rounded-xl bg-teal-500/10 border border-teal-500/30 hover:bg-teal-500/20 text-left transition-all group">
            <div class="text-xs font-bold text-teal-300 group-hover:text-white">Agent Console</div>
            <div class="text-[10px] text-slate-400 font-mono truncate">agent@demo.com</div>
          </button>
        </div>
      </div>
      <div class="mt-6 pt-6 border-t border-white/10 text-center">
        <p class="text-xs text-slate-400">
          New here?
          <a href="{{ route('register') }}" class="text-purple-300 font-bold hover:text-white transition-colors">Create a customer account</a>
        </p>
      </div>
    </div>
  </div>
</body>

</html>