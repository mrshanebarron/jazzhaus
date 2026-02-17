@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
    @foreach([
        ['Tickets MTD',$stats['tickets_sold_mtd'],'text-gold-400'],
        ['Revenue MTD',$stats['revenue_mtd'],'text-emerald-400'],
        ['Avg Occupancy',$stats['avg_occupancy'],'text-blue-400'],
        ['Upcoming Shows',$stats['upcoming_shows'],'text-jazz-400'],
        ['Reservations',$stats['pending_reservations'],'text-amber-400'],
        ['Newsletter',$stats['newsletter_subs'],'text-gray-300'],
    ] as [$label,$val,$color])
    <div class="bg-night-900 border border-white/5 rounded-xl p-4">
        <p class="text-[10px] text-gray-500 uppercase tracking-wider">{{ $label }}</p>
        <p class="text-xl font-bold {{ $color }} mt-1">{{ $val }}</p>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-2 gap-6">
    {{-- Revenue Chart --}}
    <div class="bg-night-900 border border-white/5 rounded-xl p-6">
        <h3 class="text-sm font-semibold text-white mb-4">Weekly Revenue</h3>
        <div class="flex items-end gap-2 h-40">
            @foreach($weeklyRevenue as $i => $rev)
            @php $pct = ($rev / max($weeklyRevenue)) * 100; $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']; @endphp
            <div class="flex-1 flex flex-col items-center gap-1">
                <span class="text-[10px] text-gray-500 font-mono">{{ number_format($rev/1000,1) }}k</span>
                <div class="w-full bg-gold-400/80 rounded-t-md" style="height: {{ $pct }}%"></div>
                <span class="text-[10px] text-gray-600">{{ $days[$i] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Sales --}}
    <div class="bg-night-900 border border-white/5 rounded-xl p-6">
        <h3 class="text-sm font-semibold text-white mb-4">Recent Ticket Sales</h3>
        <div class="space-y-3">
            @foreach($recentSales as $s)
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-gold-400/10 flex items-center justify-center text-gold-400 text-xs font-bold">{{ $s['buyer'][0] }}</div>
                    <div><p class="text-sm text-white">{{ $s['event'] }}</p><p class="text-[10px] text-gray-500">{{ $s['buyer'] }} &middot; {{ $s['qty'] }} tickets</p></div>
                </div>
                <div class="text-right"><p class="text-sm font-semibold text-white font-mono">{{ $s['total'] }}</p><p class="text-[10px] text-gray-600">{{ $s['time'] }}</p></div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
