@extends('layouts.app')
@section('title', 'Menu')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Food & Drinks</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">The Menu</h1>
        <p class="text-gray-500 mt-3">Handcrafted cocktails and European brasserie cuisine</p>
    </div>

    {{-- Cocktails --}}
    <div class="mb-20">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-10 h-10 rounded-full bg-jazz-500/10 flex items-center justify-center"><svg class="w-5 h-5 text-jazz-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
            <h2 class="font-display text-2xl font-bold text-white">Cocktails</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            @foreach($cocktails as $c)
            <div class="bg-night-900 border border-white/5 rounded-xl p-5 hover:border-gold-400/10 transition-all">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <h3 class="font-display text-lg font-semibold text-white">{{ $c['name'] }}</h3>
                        @if($c['tag'])<span class="px-2 py-0.5 text-[10px] uppercase tracking-wider font-semibold rounded-full {{ $c['tag'] === 'Signature' ? 'bg-gold-400/10 text-gold-400' : ($c['tag'] === 'New' ? 'bg-emerald-400/10 text-emerald-400' : ($c['tag'] === 'Premium' ? 'bg-jazz-400/10 text-jazz-400' : 'bg-blue-400/10 text-blue-400')) }}">{{ $c['tag'] }}</span>@endif
                    </div>
                    <span class="text-sm font-semibold text-gold-400 font-mono">{{ $c['price'] }}</span>
                </div>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $c['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Wine --}}
    <div class="mb-20">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-10 h-10 rounded-full bg-velvet-600/20 flex items-center justify-center"><svg class="w-5 h-5 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg></div>
            <h2 class="font-display text-2xl font-bold text-white">Wine Selection</h2>
        </div>
        <div class="space-y-3">
            @foreach($wines as $w)
            <div class="flex items-center justify-between bg-night-900 border border-white/5 rounded-xl p-5">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="text-sm font-semibold text-white">{{ $w['name'] }}</h3>
                        <span class="px-2 py-0.5 text-[10px] uppercase tracking-wider font-semibold rounded-full {{ $w['type'] === 'Red' ? 'bg-red-400/10 text-red-400' : ($w['type'] === 'White' ? 'bg-amber-400/10 text-amber-400' : 'bg-blue-400/10 text-blue-400') }}">{{ $w['type'] }}</span>
                    </div>
                    <p class="text-xs text-gray-500">{{ $w['origin'] }}</p>
                </div>
                <span class="text-sm font-semibold text-gold-400 font-mono whitespace-nowrap">{{ $w['price'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Food --}}
    @foreach($food as $section)
    <div class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-10 h-10 rounded-full bg-emerald-500/10 flex items-center justify-center"><svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg></div>
            <h2 class="font-display text-2xl font-bold text-white">{{ $section['category'] }}</h2>
        </div>
        <div class="space-y-3">
            @foreach($section['items'] as $item)
            <div class="flex items-start justify-between bg-night-900 border border-white/5 rounded-xl p-5">
                <div class="mr-4"><h3 class="text-sm font-semibold text-white mb-1">{{ $item['name'] }}</h3><p class="text-sm text-gray-500">{{ $item['desc'] }}</p></div>
                <span class="text-sm font-semibold text-gold-400 font-mono whitespace-nowrap">{{ $item['price'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach

    <div class="text-center mt-8 p-6 bg-night-900 border border-white/5 rounded-xl">
        <p class="text-sm text-gray-400">Dietary requirements? Let us know when booking. We cater to vegetarian, vegan, and gluten-free diets.</p>
    </div>
</div>
@endsection
