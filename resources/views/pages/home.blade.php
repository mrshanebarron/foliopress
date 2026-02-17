@extends('layouts.app')
@section('title', 'Home')
@section('content')

{{-- Hero --}}
<section class="bg-stone-900 py-24 lg:py-32 px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="reveal">
            <p class="text-terra-400 text-xs font-semibold uppercase tracking-[0.2em] mb-4">Barcelona · Est. 2019</p>
            <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white leading-[1.15] mb-6">
                Books made<br>with intention
            </h1>
            <p class="text-stone-400 text-lg leading-relaxed mb-8 max-w-md">Independent publisher, library, and creative studio. We make art books that deserve to exist in the world.</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('shop') }}" class="px-7 py-3 bg-white text-stone-900 font-semibold rounded hover:bg-stone-100 transition-colors">Browse Shop</a>
                <a href="{{ route('lab') }}" class="px-7 py-3 bg-stone-800 text-stone-200 font-semibold rounded hover:bg-stone-700 transition-colors border border-stone-700">Events & Lab</a>
            </div>
        </div>
        @if($featuredBooks->count())
            <div class="grid grid-cols-2 gap-4 reveal" style="transition-delay: 200ms">
                @foreach($featuredBooks->take(4) as $i => $book)
                    <a href="{{ route('book', $book->slug) }}" class="group {{ $i === 0 ? 'row-span-2' : '' }}">
                        <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full {{ $i === 0 ? 'h-full' : 'h-48' }} object-cover rounded-lg group-hover:opacity-90 transition-opacity">
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- New Releases --}}
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-baseline justify-between mb-10">
            <h2 class="font-serif text-3xl font-bold text-stone-900">New & Featured</h2>
            <a href="{{ route('shop') }}" class="text-sm text-stone-500 hover:text-stone-800 font-medium">View all &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredBooks as $book)
                <a href="{{ route('book', $book->slug) }}" class="group reveal">
                    <div class="aspect-[3/4] overflow-hidden rounded-lg mb-4 bg-stone-100">
                        <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <p class="text-stone-400 text-xs uppercase tracking-wider mb-1">{{ $book->author }}</p>
                    <h3 class="font-serif text-lg font-semibold text-stone-900 group-hover:text-terra-600 transition-colors">{{ $book->title }}</h3>
                    <p class="text-stone-500 text-sm mt-1">
                        @if($book->price_special)
                            From £{{ number_format($book->price_trade, 0) }}
                        @else
                            £{{ number_format($book->price_trade, 0) }}
                        @endif
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- What We Do --}}
<section class="py-20 px-6 bg-stone-900">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach([
                ['Publish', 'Art books, photography monographs, and critical writing. Short runs, high craft, global distribution.', route('shop')],
                ['Gather', 'Workshops, exhibitions, reading rooms, and a zine fair. Our lab programme brings people together around books and making.', route('lab')],
                ['Support', 'Editorial consultancy, production services, and curatorial guidance. We help artists and organisations make their books.', route('services')],
            ] as [$title, $desc, $link])
                <div class="reveal">
                    <h3 class="font-serif text-2xl text-white mb-3">{{ $title }}</h3>
                    <p class="text-stone-400 text-sm leading-relaxed mb-4">{{ $desc }}</p>
                    <a href="{{ $link }}" class="text-terra-400 text-sm font-semibold hover:text-terra-300">Learn more &rarr;</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Upcoming Events --}}
@if($upcomingEvents->count())
<section class="py-20 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-baseline justify-between mb-10">
            <h2 class="font-serif text-3xl font-bold text-stone-900">Upcoming</h2>
            <a href="{{ route('lab') }}" class="text-sm text-stone-500 hover:text-stone-800 font-medium">All events &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($upcomingEvents as $event)
                <a href="{{ route('event', $event->slug) }}" class="group reveal">
                    <div class="aspect-[4/3] overflow-hidden rounded-lg mb-4 bg-stone-100">
                        <img src="{{ $event->image }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="flex items-center gap-2 text-xs text-stone-400 mb-1.5">
                        <span class="text-terra-500 font-semibold uppercase">{{ \Carbon\Carbon::parse($event->starts_at)->format('M d') }}</span>
                        <span>&middot;</span>
                        <span class="capitalize">{{ str_replace('_', ' ', $event->type) }}</span>
                    </div>
                    <h3 class="font-serif text-lg font-semibold text-stone-900 group-hover:text-terra-600 transition-colors">{{ $event->title }}</h3>
                    @if($event->free)
                        <span class="text-xs text-stone-400 mt-1">Free entry</span>
                    @elseif($event->price)
                        <span class="text-xs text-stone-400 mt-1">€{{ number_format($event->price, 0) }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Latest Episode --}}
@if($latestEpisode)
<section class="py-16 px-6 bg-stone-150 border-y border-stone-200">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10 items-center reveal">
            <div class="lg:col-span-2">
                <img src="{{ $latestEpisode->image }}" alt="{{ $latestEpisode->title }}" class="w-full aspect-square object-cover rounded-xl">
            </div>
            <div class="lg:col-span-3">
                <p class="text-terra-500 text-xs font-semibold uppercase tracking-widest mb-2">Latest Episode</p>
                <h3 class="font-serif text-2xl md:text-3xl font-bold text-stone-900 mb-3">{{ $latestEpisode->title }}</h3>
                <p class="text-stone-500 leading-relaxed mb-4">{{ $latestEpisode->description }}</p>
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-stone-400">S{{ $latestEpisode->season }}E{{ $latestEpisode->number }}</span>
                    @if($latestEpisode->duration_minutes)
                        <span class="text-stone-400">{{ $latestEpisode->duration_minutes }} min</span>
                    @endif
                    <a href="{{ route('episode', $latestEpisode->slug) }}" class="text-terra-600 font-semibold hover:text-terra-700">Listen &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Visit --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto text-center reveal">
        <p class="text-terra-500 text-xs font-semibold uppercase tracking-[0.2em] mb-3">Visit Us</p>
        <h2 class="font-serif text-3xl md:text-4xl font-bold text-stone-900 mb-4">Open Tuesday to Saturday</h2>
        <p class="text-stone-500 max-w-lg mx-auto mb-6">Browse our library, see the current exhibition, or pick up a book from the shop. Carrer de Pallars, 85 — Poblenou, Barcelona.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('library') }}" class="px-7 py-3 bg-stone-900 text-white font-semibold rounded hover:bg-stone-800 transition-colors">Library & Memberships</a>
            <a href="{{ route('contact') }}" class="px-7 py-3 border border-stone-300 text-stone-700 font-semibold rounded hover:bg-stone-100 transition-colors">Get Directions</a>
        </div>
    </div>
</section>

@endsection
