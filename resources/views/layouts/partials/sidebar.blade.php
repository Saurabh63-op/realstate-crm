<aside class="app-sidebar w-64 shrink-0 flex flex-col" :class="sidebar && 'is-open'">
  <div class="px-5 py-5 flex items-center justify-between border-b border-gray-200">
    <a href="{{ $nav[0]['items'][0]['href'] }}" class="flex items-center gap-2.5 min-w-0">
      <div class="brand-mark w-9 h-9 rounded-xl text-sm">RC</div>
      <div class="min-w-0">
        <div class="font-extrabold text-[15px] text-gray-900 leading-tight">RealCRM</div>
        <div class="text-[11px] text-gray-500 font-medium truncate">{{ $consoleLabel }}</div>
      </div>
    </a>
    <button type="button" @click="sidebar = false" class="icon-btn lg:hidden" aria-label="Close navigation">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
  </div>

  <nav class="flex-1 px-3 py-2 overflow-y-auto">
    @foreach($nav as $group)
      <div class="sidebar-section">{{ $group['group'] }}</div>
      <div class="space-y-0.5">
        @foreach($group['items'] as $item)
          @php $active = request()->is(trim($item['href'], '/') . '*'); @endphp
          <a href="{{ $item['href'] }}" class="sidebar-link flex items-center gap-3 px-3 py-2 text-[13.5px] {{ $active ? 'is-active' : '' }}">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
            <span>{{ $item['label'] }}</span>
          </a>
        @endforeach
      </div>
    @endforeach
  </nav>

  <div class="px-3 py-3 border-t border-gray-200">
    <div class="flex items-center gap-3 px-2 py-2 mb-1">
      <div class="avatar-chip w-9 h-9 text-xs">{{ auth()->user()->initials() }}</div>
      <div class="min-w-0">
        <div class="text-[13px] font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</div>
        <div class="text-[11px] text-gray-500 truncate">{{ auth()->user()->email }}</div>
      </div>
    </div>
    <form method="POST" action="/logout">
      @csrf
      <button class="w-full flex items-center gap-3 px-3 py-2 rounded-[10px] text-[13.5px] text-gray-600 hover:bg-gray-50">
        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        Sign out
      </button>
    </form>
  </div>
</aside>
