@extends('layouts.admin')
@section('title', 'Reservations')
@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-400">{{ count($reservations) }} upcoming reservations</p>
    <button class="px-4 py-2 bg-gold-400 hover:bg-gold-500 text-night-950 text-xs font-semibold rounded-full transition-all">+ New Reservation</button>
</div>

<div class="space-y-3">
    @foreach($reservations as $r)
    @php $sc = $r['status'] === 'confirmed' ? 'emerald' : 'amber'; @endphp
    <div class="bg-night-900 border border-white/5 rounded-xl p-5 hover:border-white/10 transition-all">
        <div class="flex items-start justify-between mb-3">
            <div>
                <div class="flex items-center gap-3">
                    <h3 class="text-sm font-semibold text-white">{{ $r['name'] }}</h3>
                    <span class="px-2.5 py-0.5 bg-{{ $sc }}-400/10 text-{{ $sc }}-400 text-[10px] font-semibold rounded-full capitalize">{{ $r['status'] }}</span>
                </div>
                <p class="text-xs text-gray-500 mt-1">{{ $r['date'] }} at {{ $r['time'] }} &middot; {{ $r['guests'] }} guests &middot; {{ $r['table'] }}</p>
            </div>
            <div class="flex gap-2">
                @if($r['status'] === 'pending')
                <button class="px-3 py-1.5 bg-emerald-400/10 text-emerald-400 text-xs font-medium rounded-lg hover:bg-emerald-400/20 transition-all">Confirm</button>
                @endif
                <button class="px-3 py-1.5 bg-night-800 border border-white/10 text-gray-400 text-xs font-medium rounded-lg hover:text-white transition-all">Edit</button>
            </div>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 text-xs">
            <div><span class="text-gray-600">Event:</span> <span class="text-gray-300">{{ $r['event'] }}</span></div>
            <div><span class="text-gray-600">Phone:</span> <span class="text-gray-300">{{ $r['phone'] }}</span></div>
            @if($r['notes'])<div class="sm:col-span-1"><span class="text-gray-600">Notes:</span> <span class="text-amber-400/80">{{ $r['notes'] }}</span></div>@endif
        </div>
    </div>
    @endforeach
</div>
@endsection
