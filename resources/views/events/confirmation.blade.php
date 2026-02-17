@extends('layouts.app')
@section('title', 'Booking Confirmed')
@section('content')
<div class="max-w-2xl mx-auto px-6 py-24 text-center">
    <div class="w-16 h-16 rounded-full bg-emerald-400/10 flex items-center justify-center mx-auto mb-6">
        <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>
    <h1 class="font-display text-4xl font-bold text-white mb-3">You're In!</h1>
    <p class="text-gray-400 mb-10">Your tickets for {{ $event['title'] }} have been confirmed. Check your email for the e-tickets.</p>

    <div class="bg-night-900 border border-white/5 rounded-2xl p-8 text-left mb-8">
        <div class="grid sm:grid-cols-2 gap-6">
            <div><p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Booking Reference</p><p class="text-lg font-mono font-bold text-gold-400">{{ $booking['ref'] }}</p></div>
            <div><p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Guest Name</p><p class="text-sm text-white">{{ $booking['name'] }}</p></div>
            <div><p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Event</p><p class="text-sm text-white">{{ $event['title'] }}</p></div>
            <div><p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Date & Time</p><p class="text-sm text-white">{{ $event['date'] }} &middot; Doors {{ $event['doors'] }}</p></div>
            <div><p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Tickets</p><p class="text-sm text-white">{{ $booking['tickets'] }}x General Admission</p></div>
            <div><p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Total Paid</p><p class="text-sm font-bold text-white">CHF {{ $booking['total'] }}</p></div>
        </div>
        <div class="mt-6 pt-6 border-t border-white/5">
            <p class="text-xs text-gray-500"><strong class="text-gray-400">Venue:</strong> JazzHaus, Gotthardstrasse 12, 8800 Thalwil</p>
            <p class="text-xs text-gray-500 mt-1"><strong class="text-gray-400">Note:</strong> Doors open {{ $event['doors'] }}. Show starts {{ $event['time'] }}. Please arrive 15 minutes early.</p>
        </div>
    </div>

    <div class="flex justify-center gap-4">
        <a href="{{ route('events.index') }}" class="px-6 py-2.5 bg-gold-400/10 text-gold-400 text-sm font-semibold rounded-full hover:bg-gold-400 hover:text-night-950 transition-all">Browse More Events</a>
        <a href="{{ route('home') }}" class="px-6 py-2.5 border border-white/10 text-gray-400 text-sm font-medium rounded-full hover:border-gold-400/50 hover:text-gold-400 transition-all">Back to Home</a>
    </div>
</div>
@endsection
