@extends('layouts.app')
@section('title', $event['title'])
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <a href="{{ route('events.index') }}" class="text-sm text-gray-600 hover:text-gold-400 transition-colors">&larr; All Events</a>

    <div class="mt-8 grid lg:grid-cols-3 gap-10">
        {{-- Main Content --}}
        <div class="lg:col-span-2">
            <span class="inline-block px-3 py-1 bg-gold-400/10 text-gold-400 text-xs uppercase tracking-wider font-semibold rounded-full mb-4">{{ $event['genre'] }}</span>
            <h1 class="font-display text-4xl md:text-5xl font-bold text-white mb-2">{{ $event['title'] }}</h1>
            <p class="text-lg text-gray-400 mb-8">{{ $event['subtitle'] }}</p>

            <div class="flex flex-wrap gap-6 mb-10 text-sm">
                <div class="flex items-center gap-2 text-gray-400"><svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>{{ $event['date'] }}</div>
                <div class="flex items-center gap-2 text-gray-400"><svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Doors {{ $event['doors'] }} &middot; Show {{ $event['time'] }}</div>
                <div class="flex items-center gap-2 text-gray-400"><svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>JazzHaus, Thalwil</div>
            </div>

            <div class="prose prose-invert max-w-none mb-10">
                <p class="text-gray-300 leading-relaxed text-base">{{ $event['description'] }}</p>
            </div>

            {{-- Artists --}}
            <div class="mb-10">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">On Stage</h3>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach($event['artists'] as $artist)
                    @php [$name, $role] = array_pad(explode(' — ', $artist, 2), 2, ''); @endphp
                    <div class="flex items-center gap-3 bg-night-900 border border-white/5 rounded-xl p-4">
                        <div class="w-10 h-10 rounded-full bg-gold-400/10 flex items-center justify-center text-gold-400 font-display font-bold text-sm">{{ $name[0] }}</div>
                        <div><p class="text-sm font-medium text-white">{{ $name }}</p>@if($role)<p class="text-xs text-gray-500">{{ $role }}</p>@endif</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Venue Info --}}
            <div class="bg-night-900 border border-white/5 rounded-xl p-6">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-3">Venue Details</h3>
                <div class="grid sm:grid-cols-3 gap-4 text-sm text-gray-400">
                    <div><p class="text-gray-600 text-xs mb-1">Capacity</p><p>{{ $event['capacity'] }} seats (intimate setting)</p></div>
                    <div><p class="text-gray-600 text-xs mb-1">Food & Drinks</p><p>Full menu & cocktail bar available</p></div>
                    <div><p class="text-gray-600 text-xs mb-1">Age Restriction</p><p>18+ (ID required)</p></div>
                </div>
            </div>
        </div>

        {{-- Ticket Sidebar --}}
        <div>
            <div class="bg-night-900 border border-white/5 rounded-2xl p-6 sticky top-28">
                <h3 class="font-display text-xl font-bold text-white mb-4">Get Tickets</h3>

                @php $pct = round($event['sold']/$event['capacity']*100); $remaining = $event['capacity'] - $event['sold']; @endphp
                <div class="mb-6">
                    <div class="flex items-center justify-between text-xs mb-1.5"><span class="text-gray-500">{{ $event['sold'] }} / {{ $event['capacity'] }} sold</span><span class="{{ $pct > 80 ? 'text-red-400' : 'text-gray-500' }}">{{ $remaining }} left</span></div>
                    <div class="h-2 bg-night-800 rounded-full overflow-hidden"><div class="h-full rounded-full {{ $pct > 80 ? 'bg-red-400' : ($pct > 60 ? 'bg-jazz-400' : 'bg-gold-400') }}" style="width:{{ $pct }}%"></div></div>
                </div>

                <div class="space-y-3 mb-6">
                    <div class="flex items-center justify-between p-4 bg-night-800 rounded-xl border border-white/5">
                        <div><p class="text-sm font-medium text-white">General Admission</p><p class="text-xs text-gray-500">Standing & unreserved seating</p></div>
                        <p class="font-display text-lg font-bold text-white">CHF {{ $event['price'] }}</p>
                    </div>
                    @if($event['vip_price'])
                    <div class="flex items-center justify-between p-4 bg-night-800 rounded-xl border border-gold-400/20">
                        <div><p class="text-sm font-medium text-gold-400">VIP Experience</p><p class="text-xs text-gray-500">Reserved table, welcome drink, meet & greet</p></div>
                        <p class="font-display text-lg font-bold text-gold-400">CHF {{ $event['vip_price'] }}</p>
                    </div>
                    @endif
                </div>

                <a href="{{ route('events.checkout', $event['id']) }}" class="block w-full py-3.5 bg-gold-400 hover:bg-gold-500 text-night-950 text-sm font-bold rounded-full text-center transition-all">Buy Tickets</a>

                <p class="text-[10px] text-gray-600 text-center mt-3">Tickets are non-refundable. Date transfers available up to 48h before the show.</p>
            </div>
        </div>
    </div>

    {{-- Related Events --}}
    @if(count($related))
    <div class="mt-20">
        <h2 class="font-display text-2xl font-bold text-white mb-8">More Upcoming Shows</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($related as $r)
            <a href="{{ route('events.show', $r['id']) }}" class="group bg-night-900 border border-white/5 rounded-xl p-6 hover:border-gold-400/20 transition-all">
                <span class="text-[10px] text-gold-400 uppercase tracking-wider font-semibold">{{ $r['genre'] }}</span>
                <h3 class="font-display text-lg font-bold text-white group-hover:text-gold-400 transition-colors mt-2 mb-1">{{ $r['title'] }}</h3>
                <p class="text-xs text-gray-500 mb-3">{{ $r['date'] }} &middot; {{ $r['time'] }}</p>
                <div class="flex items-center justify-between"><span class="text-sm font-bold text-white">CHF {{ $r['price'] }}</span><span class="text-xs text-gray-600">{{ $r['capacity'] - $r['sold'] }} seats left</span></div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
