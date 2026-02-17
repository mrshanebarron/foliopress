@extends('layouts.app')
@section('title', $event->title)
@section('content')

<section class="py-12 px-6">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('lab') }}" class="text-stone-400 text-sm hover:text-stone-600 transition-colors">&larr; Back to Lab</a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mt-8">
            <div class="lg:col-span-2 reveal">
                <img src="{{ $event->image }}" alt="{{ $event->title }}" class="w-full aspect-[3/2] object-cover rounded-xl mb-8">
                <span class="text-terra-500 text-xs font-semibold uppercase tracking-widest">{{ str_replace('_', ' ', $event->type) }}</span>
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-stone-900 mt-2 mb-6">{{ $event->title }}</h1>
                <div class="text-stone-600 leading-relaxed space-y-4">
                    @foreach(explode("\n", $event->description) as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>
            </div>

            <div class="reveal" style="transition-delay: 150ms">
                <div class="sticky top-24 space-y-6">
                    <div class="bg-white border border-stone-200 rounded-xl p-6">
                        <dl class="space-y-4 text-sm">
                            <div>
                                <dt class="text-stone-400 text-xs uppercase tracking-wider mb-1">Date</dt>
                                <dd class="text-stone-900 font-semibold">{{ \Carbon\Carbon::parse($event->starts_at)->format('l, M d, Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-stone-400 text-xs uppercase tracking-wider mb-1">Time</dt>
                                <dd class="text-stone-900">{{ \Carbon\Carbon::parse($event->starts_at)->format('H:i') }}@if($event->ends_at) – {{ \Carbon\Carbon::parse($event->ends_at)->format('H:i') }}@endif</dd>
                            </div>
                            <div>
                                <dt class="text-stone-400 text-xs uppercase tracking-wider mb-1">Location</dt>
                                <dd class="text-stone-900">{{ $event->location }}</dd>
                            </div>
                            @if(!$event->free && $event->price)
                                <div>
                                    <dt class="text-stone-400 text-xs uppercase tracking-wider mb-1">Price</dt>
                                    <dd class="text-stone-900 font-semibold">€{{ number_format($event->price, 0) }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if(\Carbon\Carbon::parse($event->starts_at)->isFuture())
                            @if($event->capacity)
                                <div class="mt-4 mb-3">
                                    <div class="flex justify-between text-xs text-stone-400 mb-1">
                                        <span>{{ $event->registered }}/{{ $event->capacity }} spots filled</span>
                                        <span>{{ $event->capacity - $event->registered }} left</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-stone-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-terra-500 rounded-full" style="width: {{ min(100, round(($event->registered / $event->capacity) * 100)) }}%"></div>
                                    </div>
                                </div>
                            @endif
                            <button class="w-full py-3 mt-4 bg-stone-900 text-white font-semibold rounded-lg hover:bg-stone-800 transition-colors">
                                {{ $event->free ? 'Register — Free' : 'Book Now — €' . number_format($event->price, 0) }}
                            </button>
                        @else
                            <p class="mt-4 text-sm text-stone-400 text-center py-2 bg-stone-50 rounded-lg">This event has ended</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
