<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#6d28d9">
  <title>Sign in · RealCRM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen lg:grid lg:grid-cols-2">
  {{-- Brand panel --}}
  <div class="relative hidden lg:flex flex-col justify-between p-12 text-white overflow-hidden" style="background: linear-gradient(150deg, #4c1d95 0%, #6d28d9 45%, #0ea5e9 100%)">
    <div class="absolute -top-24 -left-20 w-96 h-96 rounded-full bg-white/10 blur-3xl"></div>
    <div class="absolute bottom-[-6rem] right-[-4rem] w-[26rem] h-[26rem] rounded-full bg-cyan-300/20 blur-3xl"></div>

    <div class="relative flex items-center gap-3">
      <div class="w-11 h-11 rounded-2xl bg-white/15 backdrop-blur flex items-center justify-center font-extrabold">RC</div>
      <div class="text-lg font-extrabold tracking-tight">RealCRM</div>
    </div>

    <div class="relative max-w-md">
      <h2 class="text-4xl font-extrabold leading-tight tracking-tight">Every lead, site visit and booking in one place.</h2>
      <p class="mt-4 text-white/75 leading-relaxed">A CRM built for builders and sales teams — track the pipeline from first enquiry to final payment.</p>
      <div class="mt-10 grid grid-cols-3 gap-4">
        @foreach([['Properties','5+'],['Leads tracked','32'],['Agents','4']] as $m)
          <div class="rounded-2xl bg-white/10 backdrop-blur px-4 py-3 border border-white/15">
            <div class="text-2xl font-extrabold">{{ $m[1] }}</div>
            <div class="text-[11px] uppercase tracking-widest text-white/70 font-semibold">{{ $m[0] }}</div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="relative text-xs text-white/60">© {{ date('Y') }} RealCRM · Real Estate CRM</div>
  </div>

  {{-- Form panel --}}
  <div class="flex items-center justify-center p-6 sm:p-10 min-h-screen lg:min-h-0" style="background: var(--bg-main)">
    <div class="w-full max-w-sm">
      <div class="lg:hidden flex items-center gap-2.5 mb-8">
        <div class="brand-mark w-10 h-10 rounded-xl">RC</div>
        <div class="font-extrabold text-lg text-gray-900">RealCRM</div>
      </div>

      <h1 class="text-2xl font-extrabold text-gray-900">Welcome back</h1>
      <p class="text-sm text-gray-500 mt-1.5">Sign in to your RealCRM workspace.</p>

      @if($errors->any())
        <div class="mt-6 p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm space-y-0.5">
          @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
      @endif

      <form method="POST" action="/login" class="mt-7 space-y-4">
        @csrf
        <div>
          <label class="label" for="email">Email address</label>
          <input id="email" type="email" name="email" value="{{ old('email','builder@demo.com') }}" required autocomplete="email" class="input" placeholder="you@company.com">
        </div>
        <div>
          <label class="label" for="password">Password</label>
          <input id="password" type="password" name="password" value="password" required autocomplete="current-password" class="input" placeholder="••••••••">
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-600 select-none cursor-pointer">
          <input type="checkbox" name="remember" class="rounded border-gray-300"> Keep me signed in
        </label>
        <button type="submit" class="btn btn-lg btn-primary w-full">Sign in</button>
      </form>

      <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-4">
        <div class="text-[11px] font-bold uppercase tracking-widest text-gray-400 mb-2.5">Demo accounts</div>
        <div class="space-y-2 text-[13px]">
          <div class="flex items-center justify-between gap-3">
            <span class="text-gray-500">Builder</span>
            <span class="font-mono text-gray-700">builder@demo.com</span>
          </div>
          <div class="flex items-center justify-between gap-3">
            <span class="text-gray-500">Agent</span>
            <span class="font-mono text-gray-700">agent@demo.com</span>
          </div>
          <div class="flex items-center justify-between gap-3 pt-1 border-t border-gray-100">
            <span class="text-gray-500">Password</span>
            <span class="font-mono text-gray-700">password</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
