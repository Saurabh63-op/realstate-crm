<header class="app-header h-16 px-4 sm:px-6 flex items-center justify-between gap-3">
  <div class="flex items-center gap-3 min-w-0">
    <button type="button" @click="sidebar = true" class="icon-btn lg:hidden" aria-label="Open navigation">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div class="min-w-0">
      <h1 class="text-[17px] font-bold text-gray-900 truncate">@yield('page_title','Dashboard')</h1>
      <p class="text-[11px] text-gray-500 truncate hidden sm:block">@yield('page_subtitle', now()->format('l, d M Y'))</p>
    </div>
  </div>

  <div class="flex items-center gap-2">
    @if(!empty($quickAction))
      <a href="{{ $quickAction['href'] }}" class="btn {{ $quickAction['class'] ?? 'btn-primary' }} hidden sm:inline-flex">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        {{ $quickAction['label'] }}
      </a>
    @endif

    <button type="button" @click="theme = theme === 'dark' ? 'light' : 'dark'" class="icon-btn" :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'">
      <svg x-show="theme === 'light'" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
      <svg x-show="theme === 'dark'" class="w-[18px] h-[18px] text-amber-400" style="display:none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    </button>

    <div class="avatar-chip w-9 h-9 text-xs" title="{{ auth()->user()->name }}">{{ auth()->user()->initials() }}</div>
  </div>
</header>
