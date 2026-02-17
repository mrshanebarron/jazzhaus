@extends('layouts.app')
@section('title', 'About')
@section('content')
<div class="max-w-5xl mx-auto px-6 py-16">
    <div class="text-center mb-16">
        <p class="text-gold-400 text-xs uppercase tracking-[0.3em] font-semibold mb-2">Est. 2014</p>
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white">Our Story</h1>
    </div>

    <div class="max-w-3xl mx-auto mb-20">
        <p class="font-display text-xl text-gray-300 italic leading-relaxed mb-6">"We wanted to build a place where the music was close enough to feel, where the acoustics were designed for listening, and where every drink was as considered as every note on stage."</p>
        <p class="text-sm text-gold-400 font-medium">— Thierry Lang & Elena Rossi, Founders</p>
    </div>

    <div class="grid md:grid-cols-2 gap-16 mb-20">
        <div>
            <h2 class="font-display text-2xl font-bold text-white mb-4">The Beginning</h2>
            <p class="text-sm text-gray-400 leading-relaxed mb-4">JazzHaus was born in 2014 when Swiss jazz pianist Thierry Lang and hospitality veteran Elena Rossi discovered a neglected wine cellar on Gotthardstrasse. Where others saw decay, they saw potential — barrel-vaulted ceilings that would create natural reverb, stone walls that would absorb and warm sound, and an intimacy that larger venues could never offer.</p>
            <p class="text-sm text-gray-400 leading-relaxed">They spent 18 months transforming the space. The 120-seat venue was designed from the stage outward — every seat positioned for optimal acoustics, every light tuned to complement the mood of live performance.</p>
        </div>
        <div>
            <h2 class="font-display text-2xl font-bold text-white mb-4">The Philosophy</h2>
            <p class="text-sm text-gray-400 leading-relaxed mb-4">We believe jazz is best experienced up close. Our stage sits at the same level as the audience — no elevated platform, no barrier between musician and listener. When Marcus Miller plays a bass solo, you feel it in your chest. When a vocalist whispers the last note of a ballad, the room holds its breath together.</p>
            <p class="text-sm text-gray-400 leading-relaxed">The bar follows the same philosophy. Every cocktail is built to complement the evening, not compete with it. Our wine list features Swiss producers alongside international classics, and our kitchen serves brasserie cuisine designed for sharing.</p>
        </div>
    </div>

    {{-- Team --}}
    <div class="mb-20">
        <h2 class="font-display text-2xl font-bold text-white text-center mb-10">The Team</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['Thierry Lang','Co-Founder & Artistic Director','Swiss jazz pianist with 30+ albums and collaborations with everyone from Bobby McFerrin to the Zurich Tonhalle Orchestra. He curates every show at JazzHaus personally.'],
                ['Elena Rossi','Co-Founder & General Manager','Former F&B director at Dolder Grand Zürich. She brings 20 years of hospitality expertise and the conviction that great service is invisible — you just feel right.'],
                ['Marc Ducret','Head Bartender','Award-winning mixologist and jazz vinyl collector. His cocktail menu changes seasonally and every drink is named after a jazz standard. Try the Miles Ahead.'],
            ] as [$name,$role,$bio])
            <div class="bg-night-900 border border-white/5 rounded-xl p-6">
                <div class="w-14 h-14 rounded-full bg-gold-400/10 flex items-center justify-center text-gold-400 font-display font-bold text-xl mb-4">{{ $name[0] }}</div>
                <h3 class="text-base font-semibold text-white">{{ $name }}</h3>
                <p class="text-xs text-gold-400 font-medium mb-3">{{ $role }}</p>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $bio }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recognition --}}
    <div class="bg-night-900 border border-white/5 rounded-2xl p-10 text-center">
        <h2 class="font-display text-2xl font-bold text-white mb-6">Recognition</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['DownBeat Magazine','Best International Jazz Venue 2025','The gold standard for small venue programming.'],
                ['Zürich Tourism','Cultural Venue of the Year 2024','A gem on the lake that puts Thalwil on the map.'],
                ['Swiss Jazz Award','Outstanding Venue Contribution 2023','For a decade of dedication to live jazz.'],
            ] as [$source,$award,$quote])
            <div>
                <p class="text-sm font-semibold text-gold-400 mb-1">{{ $award }}</p>
                <p class="text-xs text-gray-500 mb-2">{{ $source }}</p>
                <p class="text-xs text-gray-600 italic">"{{ $quote }}"</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
