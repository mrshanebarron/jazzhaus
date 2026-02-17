@extends('layouts.app')
@section('title', 'Events')
@section('content')
<div class="max-w-6xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Live Music Calendar</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">Upcoming Shows</h1>
    </div>

    {{-- Genre Filter --}}
    <div class="flex flex-wrap justify-center gap-2 mb-12" x-data="{ active: 'All' }">
        @foreach($genres as $g)
        <button @click="active = '{{ $g }}'" :class="active === '{{ $g }}' ? 'bg-gold-400 text-night-950' : 'bg-night-800 text-gray-400 hover:text-white'" class="px-4 py-2 text-xs font-semibold rounded-full transition-all tracking-wide">{{ $g }}</button>
        @endforeach
    </div>

    <div class="space-y-4">
        @foreach($events as $event)
        <a href="{{ route('events.show', $event['id']) }}" class="group block bg-night-900 border border-white/5 rounded-xl hover:border-gold-400/20 transition-all overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center gap-6 p-6">
                {{-- Date --}}
                <div class="text-center md:w-24 shrink-0">
                    <p class="text-gold-400 text-xs uppercase tracking-wider font-semibold">{{ explode(',', $event['date'])[0] }}</p>
                    <p class="font-display text-3xl font-bold text-white">{{ trim(explode(',', $event['date'])[1] ?? '') }}</p>
                </div>

                <div class="w-px h-12 bg-white/5 hidden md:block"></div>

                {{-- Details --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-1">
                        <h3 class="font-display text-xl font-bold text-white group-hover:text-gold-400 transition-colors truncate">{{ $event['title'] }}</h3>
                        <span class="px-2 py-0.5 bg-night-800 text-gray-500 text-[10px] uppercase tracking-wider rounded-full shrink-0">{{ $event['genre'] }}</span>
                    </div>
                    <p class="text-sm text-gray-500">{{ $event['subtitle'] }}</p>
                    <div class="flex items-center gap-4 mt-2 text-xs text-gray-600">
                        <span>Doors {{ $event['doors'] }}</span>
                        <span>Show {{ $event['time'] }}</span>
                        <span>{{ $event['capacity'] - $event['sold'] }} seats left</span>
                    </div>
                </div>

                {{-- Price & CTA --}}
                <div class="flex items-center gap-6 shrink-0">
                    <div class="text-right">
                        <p class="font-display text-2xl font-bold text-white">CHF {{ $event['price'] }}</p>
                        @if($event['vip_price'])<p class="text-[10px] text-gray-600">VIP: CHF {{ $event['vip_price'] }}</p>@endif
                    </div>
                    <div class="w-px h-10 bg-white/5 hidden md:block"></div>
                    @php $pct = round($event['sold']/$event['capacity']*100); @endphp
                    <div class="w-24 text-center">
                        <div class="h-1.5 bg-night-800 rounded-full overflow-hidden mb-1"><div class="h-full rounded-full {{ $pct > 80 ? 'bg-red-400' : ($pct > 60 ? 'bg-jazz-400' : 'bg-gold-400') }}" style="width:{{ $pct }}%"></div></div>
                        <p class="text-[10px] {{ $pct > 80 ? 'text-red-400' : 'text-gray-600' }}">{{ $pct > 85 ? 'Almost sold out' : $pct.'% sold' }}</p>
                    </div>
                    <span class="px-5 py-2.5 bg-gold-400/10 text-gold-400 text-xs font-semibold rounded-full group-hover:bg-gold-400 group-hover:text-night-950 transition-all hidden md:block">Tickets</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-12 text-center">
        <p class="text-gray-600 text-sm">Private events and group bookings? <a href="{{ route('contact') }}" class="text-gold-400 hover:text-gold-500">Contact us</a></p>
    </div>
</div>
@endsection
