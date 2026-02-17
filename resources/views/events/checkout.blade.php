@extends('layouts.app')
@section('title', 'Checkout — '.$event['title'])
@section('content')
<div class="max-w-4xl mx-auto px-6 py-16" x-data="{ qty: 2, type: 'general', total() { return this.qty * (this.type === 'vip' ? {{ $event['vip_price'] ?? $event['price'] }} : {{ $event['price'] }}) } }">
    <a href="{{ route('events.show', $event['id']) }}" class="text-sm text-gray-600 hover:text-gold-400 transition-colors">&larr; Back to event</a>

    <h1 class="font-display text-3xl font-bold text-white mt-8 mb-2">Checkout</h1>
    <p class="text-gray-500 mb-10">{{ $event['title'] }} &middot; {{ $event['date'] }}</p>

    <div class="grid lg:grid-cols-3 gap-10">
        <div class="lg:col-span-2 space-y-6">
            {{-- Ticket Selection --}}
            <div class="bg-night-900 border border-white/5 rounded-xl p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Select Tickets</h3>
                <div class="space-y-3">
                    <label class="flex items-center justify-between p-4 rounded-xl cursor-pointer transition-all" :class="type === 'general' ? 'bg-gold-400/10 border border-gold-400/30' : 'bg-night-800 border border-white/5'">
                        <div class="flex items-center gap-3">
                            <input type="radio" x-model="type" value="general" class="text-gold-400">
                            <div><p class="text-sm font-medium text-white">General Admission</p><p class="text-xs text-gray-500">Standing & unreserved seating</p></div>
                        </div>
                        <span class="text-sm font-bold text-white">CHF {{ $event['price'] }}</span>
                    </label>
                    @if($event['vip_price'])
                    <label class="flex items-center justify-between p-4 rounded-xl cursor-pointer transition-all" :class="type === 'vip' ? 'bg-gold-400/10 border border-gold-400/30' : 'bg-night-800 border border-white/5'">
                        <div class="flex items-center gap-3">
                            <input type="radio" x-model="type" value="vip" class="text-gold-400">
                            <div><p class="text-sm font-medium text-gold-400">VIP Experience</p><p class="text-xs text-gray-500">Reserved table, welcome drink, meet & greet</p></div>
                        </div>
                        <span class="text-sm font-bold text-gold-400">CHF {{ $event['vip_price'] }}</span>
                    </label>
                    @endif
                </div>
                <div class="mt-4 flex items-center gap-4">
                    <label class="text-sm text-gray-400">Quantity</label>
                    <div class="flex items-center gap-2">
                        <button @click="qty = Math.max(1, qty-1)" class="w-8 h-8 rounded-full bg-night-800 border border-white/10 text-white flex items-center justify-center hover:border-gold-400/30">-</button>
                        <span class="w-8 text-center text-white font-semibold" x-text="qty"></span>
                        <button @click="qty = Math.min(8, qty+1)" class="w-8 h-8 rounded-full bg-night-800 border border-white/10 text-white flex items-center justify-center hover:border-gold-400/30">+</button>
                    </div>
                </div>
            </div>

            {{-- Contact Details --}}
            <div class="bg-night-900 border border-white/5 rounded-xl p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Your Details</h3>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">First Name</label><input type="text" value="Thomas" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Last Name</label><input type="text" value="Weber" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Email</label><input type="email" value="t.weber@email.ch" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Phone</label><input type="tel" value="+41 79 123 4567" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400/50"></div>
                </div>
            </div>

            {{-- Payment --}}
            <div class="bg-night-900 border border-white/5 rounded-xl p-6">
                <h3 class="text-sm font-semibold text-white mb-4">Payment</h3>
                <div class="space-y-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">Card Number</label><input type="text" value="4242 4242 4242 4242" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-gold-400/50"></div>
                    <div class="grid grid-cols-2 gap-4">
                        <div><label class="text-xs text-gray-500 block mb-1.5">Expiry</label><input type="text" value="12/28" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-gold-400/50"></div>
                        <div><label class="text-xs text-gray-500 block mb-1.5">CVC</label><input type="text" value="123" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-gold-400/50"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div>
            <div class="bg-night-900 border border-white/5 rounded-2xl p-6 sticky top-28">
                <h3 class="text-sm font-semibold text-white mb-4">Order Summary</h3>
                <div class="space-y-3 text-sm mb-6">
                    <div class="flex justify-between"><span class="text-gray-400">{{ $event['title'] }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500" x-text="qty + 'x ' + (type === 'vip' ? 'VIP' : 'General')"></span><span class="text-white" x-text="'CHF ' + total()"></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Service fee</span><span class="text-white" x-text="'CHF ' + (qty * 2)"></span></div>
                    <div class="border-t border-white/5 pt-3 flex justify-between"><span class="text-white font-semibold">Total</span><span class="font-display text-xl font-bold text-gold-400" x-text="'CHF ' + (total() + qty * 2)"></span></div>
                </div>
                <a href="{{ route('events.confirmation', $event['id']) }}" class="block w-full py-3.5 bg-gold-400 hover:bg-gold-500 text-night-950 text-sm font-bold rounded-full text-center transition-all">Complete Purchase</a>
                <p class="text-[10px] text-gray-600 text-center mt-3">Secure payment via Stripe. E-tickets sent instantly.</p>
            </div>
        </div>
    </div>
</div>
@endsection
