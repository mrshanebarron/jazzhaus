@extends('layouts.admin')
@section('title', 'Tickets')
@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-400">Recent ticket purchases</p>
    <div class="flex gap-2">
        <input type="text" placeholder="Search by reference or name..." class="bg-night-800 border border-white/10 rounded-lg px-4 py-2 text-xs text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50 w-64">
        <button class="px-3 py-2 bg-night-800 border border-white/10 rounded-lg text-xs text-gray-400 hover:text-white transition-colors">Export CSV</button>
    </div>
</div>

<div class="bg-night-900 border border-white/5 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead><tr class="border-b border-white/5 text-xs text-gray-500 uppercase tracking-wider">
            <th class="text-left p-4">Reference</th>
            <th class="text-left p-4">Event</th>
            <th class="text-left p-4">Buyer</th>
            <th class="text-center p-4">Qty</th>
            <th class="text-right p-4">Total</th>
            <th class="text-left p-4">Purchased</th>
            <th class="text-center p-4">Status</th>
        </tr></thead>
        <tbody>
            @foreach($tickets as $t)
            @php $sc = $t['status'] === 'confirmed' ? 'emerald' : 'red'; @endphp
            <tr class="border-b border-white/5 hover:bg-white/[0.02]">
                <td class="p-4 font-mono text-xs text-gold-400">{{ $t['ref'] }}</td>
                <td class="p-4 text-white">{{ $t['event'] }}</td>
                <td class="p-4"><p class="text-white">{{ $t['buyer'] }}</p><p class="text-[10px] text-gray-600">{{ $t['email'] }}</p></td>
                <td class="p-4 text-center text-gray-400">{{ $t['qty'] }}</td>
                <td class="p-4 text-right font-mono text-white">{{ $t['total'] }}</td>
                <td class="p-4 text-xs text-gray-500">{{ $t['purchased'] }}</td>
                <td class="p-4 text-center"><span class="px-2.5 py-0.5 bg-{{ $sc }}-400/10 text-{{ $sc }}-400 text-[10px] font-semibold rounded-full capitalize">{{ $t['status'] }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
