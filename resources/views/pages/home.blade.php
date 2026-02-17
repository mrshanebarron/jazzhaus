@extends('layouts.app')
@section('title', 'Live Jazz & Cocktails')
@section('content')

{{-- Hero --}}
<section class="relative min-h-[90vh] flex items-center justify-center bg-noise overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-night-950 via-night-950/95 to-night-950"></div>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-jazz-500 rounded-full blur-[128px]"></div>
        <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-gold-400 rounded-full blur-[96px]"></div>
    </div>

    <div class="relative z-10 text-center max-w-4xl mx-auto px-6">
        <p class="text-gold-400 text-xs uppercase tracking-[0.35em] font-semibold mb-6">Live Jazz &middot; Thalwil, Switzerland</p>
        <h1 class="font-display text-6xl md:text-8xl font-bold text-white leading-none mb-6">
            Where the<br><em class="text-gradient">Music Breathes</em>
        </h1>
        <p class="text-gray-400 text-lg max-w-xl mx-auto mb-10">An intimate 120-seat jazz club featuring world-class musicians, handcrafted cocktails, and an atmosphere that turns every evening into an experience.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('events.index') }}" class="px-8 py-3.5 bg-gold-400 hover:bg-gold-500 text-night-950 font-semibold rounded-full transition-all text-sm tracking-wide">Upcoming Shows</a>
            <a href="{{ route('menu') }}" class="px-8 py-3.5 border border-white/20 hover:border-gold-400/50 text-white hover:text-gold-400 font-medium rounded-full transition-all text-sm tracking-wide">View Menu</a>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-gray-600">
        <span class="text-[10px] uppercase tracking-widest">Scroll</span>
        <div class="w-px h-8 bg-gradient-to-b from-gray-600 to-transparent"></div>
    </div>
</section>

{{-- Upcoming Events --}}
<section class="py-24 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Coming Up</p>
                <h2 class="font-display text-4xl font-bold text-white">This Week at JazzHaus</h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-sm text-gray-500 hover:text-gold-400 transition-colors hidden md:block">View all events &rarr;</a>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach($upcomingEvents as $event)
            <a href="{{ route('events.show', $event['id']) }}" class="group relative bg-night-900 border border-white/5 rounded-2xl overflow-hidden hover:border-gold-400/20 transition-all">
                <div class="absolute top-0 right-0 w-32 h-32 bg-jazz-500/5 rounded-bl-full"></div>
                <div class="p-8">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 bg-gold-400/10 text-gold-400 text-[10px] uppercase tracking-wider font-semibold rounded-full mb-3">{{ $event['genre'] }}</span>
                            <h3 class="font-display text-2xl font-bold text-white group-hover:text-gold-400 transition-colors">{{ $event['title'] }}</h3>
                        </div>
                        <span class="text-2xl font-bold text-white font-display">CHF {{ $event['price'] }}</span>
                    </div>
                    <div class="flex items-center gap-4 text-sm text-gray-500 mb-6">
                        <span class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>{{ $event['date'] }}</span>
                        <span class="flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>{{ $event['time'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex-1 mr-4">
                            <div class="h-1.5 bg-night-800 rounded-full overflow-hidden"><div class="h-full rounded-full {{ $event['sold_pct'] > 80 ? 'bg-red-400' : ($event['sold_pct'] > 60 ? 'bg-jazz-400' : 'bg-gold-400') }}" style="width:{{ $event['sold_pct'] }}%"></div></div>
                            <p class="text-[11px] text-gray-600 mt-1.5">{{ $event['sold_pct'] }}% sold</p>
                        </div>
                        <span class="px-4 py-2 bg-gold-400/10 text-gold-400 text-xs font-semibold rounded-full group-hover:bg-gold-400 group-hover:text-night-950 transition-all">Get Tickets</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Stats Bar --}}
<section class="py-16 border-y border-white/5 bg-night-900/50">
    <div class="max-w-5xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        @foreach([[$stats['years_open'],'Years of Jazz'],[$stats['shows_per_year'],'Shows Per Year'],[$stats['artists_hosted'],'Artists Hosted'],[$stats['cocktails_served'],'Cocktails Served']] as [$val,$label])
        <div>
            <p class="font-display text-4xl font-bold text-gradient">{{ $val }}</p>
            <p class="text-xs text-gray-500 uppercase tracking-wider mt-2">{{ $label }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- About Preview --}}
<section class="py-24 px-6">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-16 items-center">
        <div>
            <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Our Story</p>
            <h2 class="font-display text-4xl font-bold text-white mb-6">A Stage for the Soul</h2>
            <p class="text-gray-400 leading-relaxed mb-4">Founded in 2014 by Swiss jazz pianist Thierry Lang and restaurateur Elena Rossi, JazzHaus was born from a simple belief: great music deserves an intimate setting, and great food deserves great music.</p>
            <p class="text-gray-500 leading-relaxed mb-8">Our 120-seat venue on the shores of Lake Zürich has since hosted over 850 artists from 30 countries, earning recognition as one of Europe's finest small jazz venues.</p>
            <a href="{{ route('about') }}" class="text-gold-400 text-sm font-medium hover:text-gold-500 transition-colors">Read more about us &rarr;</a>
        </div>
        <div class="relative">
            <div class="bg-night-900 border border-white/5 rounded-2xl p-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-48 h-48 bg-jazz-500/10 rounded-bl-full"></div>
                <blockquote class="relative z-10">
                    <p class="font-display text-xl text-white italic leading-relaxed mb-4">"JazzHaus is one of those rare places where you walk in a stranger and leave feeling like you've been part of something. The music, the cocktails, the intimacy — it's everything a jazz club should be."</p>
                    <footer class="text-sm"><span class="text-gold-400 font-medium">DownBeat Magazine</span> <span class="text-gray-600">&middot; Best International Jazz Venues 2025</span></footer>
                </blockquote>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6 bg-gradient-to-b from-night-950 to-night-900">
    <div class="max-w-2xl mx-auto text-center">
        <h2 class="font-display text-4xl font-bold text-white mb-4">Don't Miss a Beat</h2>
        <p class="text-gray-400 mb-8">Join our mailing list for early access to tickets, exclusive events, and special offers.</p>
        <div class="flex gap-3 max-w-md mx-auto">
            <input type="email" placeholder="your@email.com" class="flex-1 bg-night-800 border border-white/10 rounded-full px-5 py-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50">
            <button class="px-6 py-3 bg-gold-400 hover:bg-gold-500 text-night-950 text-sm font-semibold rounded-full transition-all">Subscribe</button>
        </div>
    </div>
</section>

@endsection
