<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — JazzHaus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        jazz: { 400:'#ef9033',500:'#ec7a15',600:'#d2600b' },
                        night: { 700:'#3f3f47',800:'#28272d',900:'#1a191e',950:'#0f0e12' },
                        gold: { 400:'#d4a843',500:'#c49a38' },
                    },
                    fontFamily: { sans:['Inter','system-ui','sans-serif'], mono:['JetBrains Mono','monospace'] }
                }
            }
        }
    </script>
    <style>[x-cloak]{display:none!important}</style>
    @stack('styles')
</head>
<body class="bg-night-950 text-gray-200 font-sans antialiased">
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="w-60 bg-night-900 border-r border-white/5 flex flex-col shrink-0">
        <div class="p-5 border-b border-white/5">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full border-2 border-gold-400 flex items-center justify-center"><svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55C7.79 13 6 14.79 6 17s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg></div>
                <span class="text-sm font-bold text-white">JazzHaus <span class="text-gold-400">Admin</span></span>
            </a>
        </div>
        <nav class="flex-1 p-3 space-y-1">
            @foreach([
                ['admin.dashboard','Dashboard','M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['admin.events','Events','M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['admin.tickets','Tickets','M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
                ['admin.reservations','Reservations','M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ] as [$route,$label,$icon])
            <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs($route) ? 'bg-gold-400/10 text-gold-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }} transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/></svg>
                {{ $label }}
            </a>
            @endforeach
        </nav>
        <div class="p-4 border-t border-white/5">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xs text-gray-500 hover:text-gold-400 transition-colors"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>View Site</a>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col">
        <header class="h-14 border-b border-white/5 flex items-center justify-between px-6">
            <h1 class="text-sm font-semibold text-white">@yield('title')</h1>
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-500">Elena Rossi</span>
                <div class="w-7 h-7 rounded-full bg-gold-400/10 flex items-center justify-center text-gold-400 text-xs font-bold">ER</div>
            </div>
        </header>
        <main class="flex-1 p-6 overflow-y-auto">@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
