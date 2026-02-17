@extends('layouts.app')
@section('title', 'Podcast')
@section('content')

<section class="pt-10 pb-6 px-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="font-serif text-4xl font-bold text-stone-900 mb-2">Off the Shelf</h1>
        <p class="text-stone-500 text-sm max-w-lg">Conversations with artists, designers, writers, and publishers about how books get made — and why they matter.</p>
        <div class="flex gap-3 mt-4">
            <a href="#" class="text-xs text-stone-400 hover:text-stone-600 border border-stone-200 rounded-full px-4 py-1.5 font-medium">Apple Podcasts</a>
            <a href="#" class="text-xs text-stone-400 hover:text-stone-600 border border-stone-200 rounded-full px-4 py-1.5 font-medium">Spotify</a>
            <a href="#" class="text-xs text-stone-400 hover:text-stone-600 border border-stone-200 rounded-full px-4 py-1.5 font-medium">RSS</a>
        </div>
    </div>
</section>

{{-- Latest Episode Feature --}}
@if($episodes->count())
    @php $latest = $episodes->first(); @endphp
    <section class="px-6 pb-12">
        <div class="max-w-5xl mx-auto">
            <div class="bg-stone-900 rounded-xl overflow-hidden reveal">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-0">
                    <div class="lg:col-span-2">
                        <img src="{{ $latest->image }}" alt="{{ $latest->title }}" class="w-full h-64 lg:h-full object-cover">
                    </div>
                    <div class="lg:col-span-3 p-8 lg:p-10 flex flex-col justify-center">
                        <span class="text-terra-400 text-xs font-semibold uppercase tracking-wider mb-2">Latest Episode</span>
                        <div class="flex items-center gap-3 text-xs text-stone-500 mb-3">
                            <span>S{{ $latest->season }}E{{ $latest->number }}</span>
                            @if($latest->duration_minutes)
                                <span>&middot; {{ $latest->duration_minutes }} min</span>
                            @endif
                            <span>&middot; {{ \Carbon\Carbon::parse($latest->published_at)->format('M d, Y') }}</span>
                        </div>
                        <h2 class="font-serif text-2xl text-white mb-3">{{ $latest->title }}</h2>
                        <p class="text-stone-400 text-sm leading-relaxed mb-6">{{ Str::limit($latest->description, 200) }}</p>

                        {{-- Fake Player --}}
                        <div class="flex items-center gap-4">
                            <button class="w-12 h-12 rounded-full bg-terra-500 text-white flex items-center justify-center hover:bg-terra-600 transition-colors shrink-0">
                                <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </button>
                            <div class="flex-1">
                                <div class="w-full h-1 bg-stone-700 rounded-full">
                                    <div class="h-full w-0 bg-terra-500 rounded-full"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-stone-600 mt-1">
                                    <span>0:00</span>
                                    <span>{{ $latest->duration_minutes }}:00</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('episode', $latest->slug) }}" class="text-terra-400 text-sm font-semibold hover:text-terra-300 mt-4">Show notes &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- All Episodes --}}
@if($episodes->count() > 1)
<section class="px-6 pb-20">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-xs font-semibold text-stone-500 uppercase tracking-widest mb-6">All Episodes</h2>
        <div class="space-y-4">
            @foreach($episodes->skip(1) as $ep)
                <a href="{{ route('episode', $ep->slug) }}" class="group flex flex-col md:flex-row gap-6 bg-white border border-stone-200 rounded-xl p-5 hover:shadow-sm transition-shadow reveal">
                    <div class="shrink-0 w-full md:w-32">
                        <img src="{{ $ep->image }}" alt="{{ $ep->title }}" class="w-full h-32 md:h-full object-cover rounded-lg">
                    </div>
                    <div class="flex-1 flex flex-col justify-center">
                        <div class="flex items-center gap-3 text-xs text-stone-400 mb-2">
                            <span class="text-terra-500 font-semibold">S{{ $ep->season }}E{{ $ep->number }}</span>
                            @if($ep->duration_minutes)
                                <span>{{ $ep->duration_minutes }} min</span>
                            @endif
                            <span>{{ \Carbon\Carbon::parse($ep->published_at)->format('M d, Y') }}</span>
                        </div>
                        <h3 class="font-serif text-lg font-semibold text-stone-900 group-hover:text-terra-600 transition-colors mb-2">{{ $ep->title }}</h3>
                        <p class="text-stone-500 text-sm leading-relaxed">{{ Str::limit($ep->description, 160) }}</p>
                    </div>
                    <div class="shrink-0 flex items-center">
                        <div class="w-10 h-10 rounded-full border border-stone-200 flex items-center justify-center text-stone-400 group-hover:border-terra-500 group-hover:text-terra-500 transition-colors">
                            <svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
