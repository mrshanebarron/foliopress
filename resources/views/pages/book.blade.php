@extends('layouts.app')
@section('title', $book->title)
@section('content')

<section class="py-12 px-6">
    <div class="max-w-7xl mx-auto">
        <a href="{{ route('shop') }}" class="text-stone-400 text-sm hover:text-stone-600 transition-colors">&larr; Back to Shop</a>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mt-8">
            {{-- Image --}}
            <div class="reveal">
                <div class="aspect-[3/4] bg-stone-100 rounded-xl overflow-hidden">
                    <img src="{{ $book->image }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                </div>
            </div>

            {{-- Details --}}
            <div class="reveal" style="transition-delay: 150ms">
                <p class="text-terra-500 text-xs font-semibold uppercase tracking-widest mb-2">{{ $book->type === 'distributed' ? 'Distributed by Folio Press' : 'Folio Press' }}</p>
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-stone-900 mb-2">{{ $book->title }}</h1>
                <p class="text-stone-500 text-lg mb-6">{{ $book->author }}</p>

                <p class="text-stone-600 leading-relaxed mb-8">{{ $book->description }}</p>

                {{-- Edition Selector --}}
                <div class="mb-8" x-data="{ edition: 'trade' }">
                    <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Select Edition</label>
                    <div class="flex gap-3">
                        <button @click="edition = 'trade'" :class="edition === 'trade' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-200 text-stone-600 hover:border-stone-400'" class="flex-1 py-3 px-4 border rounded-lg text-sm font-semibold transition-colors text-center">
                            Trade Edition<br><span class="text-xs font-normal" :class="edition === 'trade' ? 'text-stone-300' : 'text-stone-400'">£{{ number_format($book->price_trade, 0) }}</span>
                        </button>
                        @if($book->price_special)
                            <button @click="edition = 'special'" :class="edition === 'special' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-200 text-stone-600 hover:border-stone-400'" class="flex-1 py-3 px-4 border rounded-lg text-sm font-semibold transition-colors text-center">
                                Special Edition<br><span class="text-xs font-normal" :class="edition === 'special' ? 'text-stone-300' : 'text-stone-400'">£{{ number_format($book->price_special, 0) }}</span>
                            </button>
                        @endif
                    </div>

                    <button class="w-full py-3.5 mt-4 bg-stone-900 text-white font-semibold rounded-lg hover:bg-stone-800 transition-colors">
                        Add to Cart — £<span x-text="edition === 'special' ? '{{ number_format($book->price_special ?? $book->price_trade, 0) }}' : '{{ number_format($book->price_trade, 0) }}'"></span>
                    </button>
                </div>

                @if($book->has_pdf)
                    <div class="flex items-center gap-2 text-sm text-terra-600 mb-6">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        PDF version available with purchase
                    </div>
                @endif

                {{-- Specs --}}
                <div class="border-t border-stone-200 pt-6">
                    <h4 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-4">Details</h4>
                    <dl class="grid grid-cols-2 gap-y-3 text-sm">
                        @if($book->publisher)
                            <dt class="text-stone-400">Publisher</dt><dd class="text-stone-800">{{ $book->publisher }}</dd>
                        @endif
                        @if($book->isbn)
                            <dt class="text-stone-400">ISBN</dt><dd class="text-stone-800 font-mono text-xs">{{ $book->isbn }}</dd>
                        @endif
                        @if($book->year)
                            <dt class="text-stone-400">Year</dt><dd class="text-stone-800">{{ $book->year }}</dd>
                        @endif
                        @if($book->pages)
                            <dt class="text-stone-400">Pages</dt><dd class="text-stone-800">{{ $book->pages }}</dd>
                        @endif
                        @if($book->dimensions)
                            <dt class="text-stone-400">Dimensions</dt><dd class="text-stone-800">{{ $book->dimensions }}</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        {{-- Related --}}
        @if($related->count())
            <div class="border-t border-stone-200 mt-20 pt-12">
                <h2 class="font-serif text-2xl font-bold text-stone-900 mb-8">You might also like</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-8">
                    @foreach($related as $r)
                        <a href="{{ route('book', $r->slug) }}" class="group reveal">
                            <div class="aspect-[3/4] overflow-hidden rounded-lg mb-3 bg-stone-100">
                                <img src="{{ $r->image }}" alt="{{ $r->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <p class="text-stone-400 text-[11px] uppercase tracking-wider">{{ $r->author }}</p>
                            <h3 class="font-serif text-sm font-semibold text-stone-900 group-hover:text-terra-600 transition-colors">{{ $r->title }}</h3>
                            <p class="text-stone-500 text-sm mt-0.5">£{{ number_format($r->price_trade, 0) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
