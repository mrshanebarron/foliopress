@extends('layouts.app')
@section('title', 'Shop')
@section('content')

<section class="pt-10 pb-6 px-6">
    <div class="max-w-7xl mx-auto">
        <h1 class="font-serif text-4xl font-bold text-stone-900 mb-2">Shop</h1>
        <p class="text-stone-500 text-sm">Books, editions, and merchandise from Folio Press and distributed publishers.</p>
    </div>
</section>

{{-- Featured Banner --}}
@if($featured)
<section class="px-6 mb-12">
    <div class="max-w-7xl mx-auto">
        <div class="bg-stone-900 rounded-xl overflow-hidden reveal">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="p-10 lg:p-14 flex flex-col justify-center">
                    <span class="text-terra-400 text-xs font-semibold uppercase tracking-widest mb-3">Book of the Month</span>
                    <h2 class="font-serif text-3xl text-white mb-3">{{ $featured->title }}</h2>
                    <p class="text-stone-400 text-sm leading-relaxed mb-4">{{ Str::limit($featured->description, 200) }}</p>
                    <a href="{{ route('book', $featured->slug) }}" class="inline-flex items-center gap-2 text-terra-400 font-semibold text-sm hover:text-terra-300">
                        View Book <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                    </a>
                </div>
                <div>
                    <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-64 lg:h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Books --}}
<section class="px-6 pb-16">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <h2 class="font-serif text-2xl font-bold text-stone-900">Books</h2>
            <div class="flex gap-2 text-xs">
                <span class="px-3 py-1 bg-stone-900 text-white rounded-full font-medium">All</span>
                <span class="px-3 py-1 bg-stone-100 text-stone-500 rounded-full font-medium cursor-pointer hover:bg-stone-200">Published</span>
                <span class="px-3 py-1 bg-stone-100 text-stone-500 rounded-full font-medium cursor-pointer hover:bg-stone-200">Distributed</span>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-x-6 gap-y-10">
            @foreach($books as $book)
                <a href="{{ route('book', $book->slug) }}" class="group reveal">
                    <div class="aspect-[3/4] overflow-hidden rounded-lg mb-3 bg-stone-100">
                        <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <p class="text-stone-400 text-[11px] uppercase tracking-wider">{{ $book->author }}</p>
                    <h3 class="font-serif text-sm font-semibold text-stone-900 group-hover:text-terra-600 transition-colors leading-snug mt-0.5">{{ $book->title }}</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-stone-600 text-sm font-medium">£{{ number_format($book->price_trade, 0) }}</span>
                        @if($book->price_special)
                            <span class="text-stone-300 text-xs">/ Special £{{ number_format($book->price_special, 0) }}</span>
                        @endif
                    </div>
                    @if($book->type === 'distributed')
                        <span class="text-stone-400 text-[10px] uppercase mt-1">Distributed</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Merchandise --}}
@if($merchandise->count())
<section class="px-6 pb-20">
    <div class="max-w-7xl mx-auto">
        <div class="border-t border-stone-200 pt-12">
            <h2 class="font-serif text-2xl font-bold text-stone-900 mb-8">Merchandise</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-10">
                @foreach($merchandise as $item)
                    <a href="{{ route('book', $item->slug) }}" class="group reveal">
                        <div class="aspect-square overflow-hidden rounded-lg mb-3 bg-stone-100">
                            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <h3 class="font-serif text-sm font-semibold text-stone-900 group-hover:text-terra-600 transition-colors">{{ $item->title }}</h3>
                        <p class="text-stone-600 text-sm mt-1">£{{ number_format($item->price_trade, 0) }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@endsection
