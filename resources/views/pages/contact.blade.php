@extends('layouts.app')
@section('title', 'Contact')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Get in Touch</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">Contact Us</h1>
    </div>

    <div class="grid md:grid-cols-2 gap-12">
        {{-- Contact Form --}}
        <div class="bg-night-900 border border-white/5 rounded-2xl p-8">
            <h2 class="font-display text-xl font-bold text-white mb-6">Send a Message</h2>
            <form class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="text-xs text-gray-500 block mb-1.5">Name</label><input type="text" placeholder="Your name" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                    <div><label class="text-xs text-gray-500 block mb-1.5">Email</label><input type="email" placeholder="you@email.com" class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50"></div>
                </div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Subject</label>
                    <select class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400/50">
                        <option>General Inquiry</option>
                        <option>Event Booking</option>
                        <option>Private Events</option>
                        <option>Table Reservation</option>
                        <option>Artist Booking</option>
                        <option>Press & Media</option>
                    </select>
                </div>
                <div><label class="text-xs text-gray-500 block mb-1.5">Message</label><textarea rows="5" placeholder="Tell us what you need..." class="w-full bg-night-800 border border-white/10 rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-gold-400/50 resize-none"></textarea></div>
                <button class="w-full py-3 bg-gold-400 hover:bg-gold-500 text-night-950 text-sm font-semibold rounded-full transition-all">Send Message</button>
            </form>
        </div>

        {{-- Info --}}
        <div class="space-y-8">
            <div class="bg-night-900 border border-white/5 rounded-2xl p-8">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Location</h3>
                <p class="text-sm text-gray-300 mb-2">Gotthardstrasse 12</p>
                <p class="text-sm text-gray-300 mb-4">8800 Thalwil, Switzerland</p>
                <div class="bg-night-800 rounded-xl aspect-video flex items-center justify-center">
                    <p class="text-xs text-gray-600">Interactive map would appear here</p>
                </div>
            </div>

            <div class="bg-night-900 border border-white/5 rounded-2xl p-8">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Hours & Contact</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Tuesday – Saturday</span><span class="text-white">6:00 PM – 2:00 AM</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Sunday – Monday</span><span class="text-gray-600">Closed</span></div>
                    <div class="border-t border-white/5 my-4"></div>
                    <div class="flex justify-between"><span class="text-gray-500">Phone</span><span class="text-white">+41 44 720 88 00</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Email</span><span class="text-white">hello@jazzhaus-thalwil.ch</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Instagram</span><span class="text-gold-400">@jazzhaus_thalwil</span></div>
                </div>
            </div>

            <div class="bg-night-900 border border-white/5 rounded-2xl p-8">
                <h3 class="text-xs font-semibold text-gold-400 uppercase tracking-wider mb-4">Private Events</h3>
                <p class="text-sm text-gray-400 leading-relaxed">Our private room seats up to 30 guests for corporate events, birthday celebrations, and special occasions. Full AV setup, dedicated staff, and custom menus available.</p>
                <p class="text-sm text-gray-500 mt-3">Contact us at <span class="text-white">events@jazzhaus-thalwil.ch</span></p>
            </div>
        </div>
    </div>
</div>
@endsection
