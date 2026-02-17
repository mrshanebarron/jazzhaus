@extends('layouts.app')
@section('title', 'Gallery')
@section('content')
<div class="max-w-6xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Moments</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">Gallery</h1>
        <p class="text-gray-500 mt-3">Glimpses from nights that turned into mornings</p>
    </div>

    <div class="columns-2 md:columns-3 gap-4 space-y-4">
        @foreach([
            ['The stage before the lights go down','aspect-[4/3]','bg-night-800'],
            ['Marcus Miller, December 2025','aspect-[3/4]','bg-night-900'],
            ['Cocktails under amber light','aspect-square','bg-night-800'],
            ['Late night jam — the crowd leans in','aspect-[4/3]','bg-night-900'],
            ['Samara Joy, standing ovation','aspect-[3/4]','bg-night-800'],
            ['The bar at golden hour','aspect-[4/3]','bg-night-900'],
            ['Vinyl corner — curated by the staff','aspect-square','bg-night-800'],
            ['New Year\'s Eve 2025','aspect-[3/4]','bg-night-900'],
            ['Sound check, afternoon light','aspect-[4/3]','bg-night-800'],
        ] as [$caption,$aspect,$bg])
        <div class="break-inside-avoid">
            <div class="relative {{ $bg }} {{ $aspect }} rounded-xl overflow-hidden group cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg class="w-12 h-12 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="absolute bottom-3 left-3 right-3 text-xs text-white opacity-0 group-hover:opacity-100 transition-opacity">{{ $caption }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-12">
        <p class="text-sm text-gray-500">Photos from real events would appear here. Follow us on Instagram <span class="text-gold-400">@jazzhaus_thalwil</span></p>
    </div>
</div>
@endsection
