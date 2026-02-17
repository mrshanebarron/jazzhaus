@extends('layouts.admin')
@section('title', 'Events')
@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-400">{{ count($events) }} upcoming events</p>
    <button class="px-4 py-2 bg-gold-400 hover:bg-gold-500 text-night-950 text-xs font-semibold rounded-full transition-all">+ New Event</button>
</div>

<div class="bg-night-900 border border-white/5 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="border-b border-white/5 text-xs text-gray-500 uppercase tracking-wider">
            <th class="text-left p-4">Event</th>
            <th class="text-left p-4">Date</th>
            <th class="text-center p-4">Capacity</th>
            <th class="text-center p-4">Sold</th>
            <th class="text-right p-4">Revenue</th>
            <th class="text-center p-4">Status</th>
            <th class="text-right p-4">Actions</th>
        </tr></thead>
        <tbody>
            @foreach($events as $e)
            @php
                $pct = round($e['sold']/$e['capacity']*100);
                $sc = ['on_sale'=>['emerald','On Sale'],'almost_sold_out'=>['red','Almost Sold Out']][$e['status']];
            @endphp
            <tr class="border-b border-white/5 hover:bg-white/[0.02]">
                <td class="p-4 font-medium text-white">{{ $e['title'] }}</td>
                <td class="p-4 text-gray-400">{{ $e['date'] }}</td>
                <td class="p-4 text-center text-gray-400">{{ $e['capacity'] }}</td>
                <td class="p-4 text-center">
                    <div class="flex items-center gap-2 justify-center">
                        <div class="w-16 h-1.5 bg-night-800 rounded-full overflow-hidden"><div class="h-full rounded-full {{ $pct > 80 ? 'bg-red-400' : 'bg-gold-400' }}" style="width:{{ $pct }}%"></div></div>
                        <span class="text-xs text-gray-500">{{ $e['sold'] }}</span>
                    </div>
                </td>
                <td class="p-4 text-right font-mono text-white">{{ $e['revenue'] }}</td>
                <td class="p-4 text-center"><span class="px-2.5 py-0.5 bg-{{ $sc[0] }}-400/10 text-{{ $sc[0] }}-400 text-[10px] font-semibold rounded-full">{{ $sc[1] }}</span></td>
                <td class="p-4 text-right"><button class="text-xs text-gray-500 hover:text-gold-400 transition-colors">Edit</button></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
