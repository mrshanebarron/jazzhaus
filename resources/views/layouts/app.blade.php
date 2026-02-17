<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JazzHaus') — Live Jazz & Cocktails in Thalwil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        jazz: { 50:'#fef7ec',100:'#fcecd3',200:'#f8d6a5',300:'#f4b76d',400:'#ef9033',500:'#ec7a15',600:'#d2600b',700:'#ae480d',800:'#8b3912',900:'#733112',950:'#3f1707' },
                        night: { 50:'#f6f6f7',100:'#e2e1e5',200:'#c4c3ca',300:'#a09fa9',400:'#7c7b87',500:'#62616d',600:'#4e4d57',700:'#3f3f47',800:'#28272d',900:'#1a191e',950:'#0f0e12' },
                        gold: { 400:'#d4a843',500:'#c49a38',600:'#a67f2e' },
                        velvet: { 600:'#7f1d1d',700:'#691a1a',800:'#531616' },
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak]{display:none!important}
        .bg-noise { background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E"); }
        .text-gradient { background: linear-gradient(135deg, #d4a843 0%, #f4b76d 50%, #d4a843 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    </style>
    @stack('styles')
</head>
<body class="bg-night-950 text-gray-200 font-sans antialiased">

{{-- Navigation --}}
<nav class="fixed top-0 inset-x-0 z-50 bg-night-950/80 backdrop-blur-xl border-b border-white/5" x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 50">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full border-2 border-gold-400 flex items-center justify-center">
                <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55C7.79 13 6 14.79 6 17s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
            </div>
            <div>
                <span class="font-display text-xl font-bold text-white tracking-wide">Jazz<span class="text-gold-400">Haus</span></span>
                <span class="block text-[9px] uppercase tracking-[0.25em] text-gold-500/60 -mt-0.5">Live Music &middot; Cocktails</span>
            </div>
        </a>

        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('events.index') }}" class="text-sm text-gray-400 hover:text-gold-400 transition-colors tracking-wide">Events</a>
            <a href="{{ route('menu') }}" class="text-sm text-gray-400 hover:text-gold-400 transition-colors tracking-wide">Menu</a>
            <a href="{{ route('gallery') }}" class="text-sm text-gray-400 hover:text-gold-400 transition-colors tracking-wide">Gallery</a>
            <a href="{{ route('about') }}" class="text-sm text-gray-400 hover:text-gold-400 transition-colors tracking-wide">About</a>
            <a href="{{ route('contact') }}" class="text-sm text-gray-400 hover:text-gold-400 transition-colors tracking-wide">Contact</a>
        </div>

        <div class="hidden md:flex items-center gap-4">
            <a href="{{ route('events.index') }}" class="px-5 py-2.5 bg-gold-400 hover:bg-gold-500 text-night-950 text-sm font-semibold rounded-full transition-all">Get Tickets</a>
        </div>

        <button @click="open=!open" class="md:hidden text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
    </div>
    <div x-show="open" x-cloak class="md:hidden px-6 pb-6 space-y-3 border-t border-white/5">
        <a href="{{ route('events.index') }}" class="block py-2 text-gray-300 hover:text-gold-400">Events</a>
        <a href="{{ route('menu') }}" class="block py-2 text-gray-300 hover:text-gold-400">Menu</a>
        <a href="{{ route('gallery') }}" class="block py-2 text-gray-300 hover:text-gold-400">Gallery</a>
        <a href="{{ route('about') }}" class="block py-2 text-gray-300 hover:text-gold-400">About</a>
        <a href="{{ route('contact') }}" class="block py-2 text-gray-300 hover:text-gold-400">Contact</a>
        <a href="{{ route('events.index') }}" class="block py-2 px-5 bg-gold-400 text-night-950 text-center font-semibold rounded-full">Get Tickets</a>
    </div>
</nav>

<main class="pt-20">@yield('content')</main>

{{-- Footer --}}
<footer class="bg-night-900 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-4 gap-12">
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full border-2 border-gold-400 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gold-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55C7.79 13 6 14.79 6 17s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>
                </div>
                <span class="font-display text-lg font-bold text-white">JazzHaus</span>
            </div>
            <p class="text-sm text-gray-500 leading-relaxed">Where the music breathes and the spirits flow. Live jazz every night in the heart of Thalwil.</p>
        </div>
        <div>
            <h4 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Quick Links</h4>
            <div class="space-y-2.5 text-sm">
                <a href="{{ route('events.index') }}" class="block text-gray-500 hover:text-gray-300 transition-colors">Upcoming Events</a>
                <a href="{{ route('menu') }}" class="block text-gray-500 hover:text-gray-300 transition-colors">Food & Drinks</a>
                <a href="{{ route('gallery') }}" class="block text-gray-500 hover:text-gray-300 transition-colors">Gallery</a>
                <a href="{{ route('about') }}" class="block text-gray-500 hover:text-gray-300 transition-colors">Our Story</a>
            </div>
        </div>
        <div>
            <h4 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Visit Us</h4>
            <div class="text-sm text-gray-500 space-y-2.5">
                <p>Gotthardstrasse 12<br>8800 Thalwil, Switzerland</p>
                <p>Tue–Sat: 6 PM – 2 AM<br>Sun–Mon: Closed</p>
                <p>+41 44 720 88 00</p>
            </div>
        </div>
        <div>
            <h4 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Stay in the Loop</h4>
            <p class="text-sm text-gray-500 mb-3">Get notified about upcoming shows and special events.</p>
            <div class="flex gap-2">
                <input type="email" placeholder="your@email.com" class="flex-1 bg-night-800 border border-white/10 rounded-full px-4 py-2 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50">
                <button class="px-4 py-2 bg-gold-400 hover:bg-gold-500 text-night-950 text-sm font-semibold rounded-full transition-all">Join</button>
            </div>
        </div>
    </div>
    <div class="border-t border-white/5 py-6 text-center">
        <p class="text-xs text-gray-600">&copy; {{ date('Y') }} JazzHaus Thalwil. All rights reserved.</p>
    </div>
</footer>

@stack('scripts')
</body>
</html>
