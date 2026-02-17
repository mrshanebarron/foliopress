@extends('layouts.app')
@section('title', $episode->title)
@section('content')

<section class="py-12 px-6">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('podcast') }}" class="text-stone-400 text-sm hover:text-stone-600 transition-colors">&larr; Back to Podcast</a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mt-8">
            <div class="lg:col-span-2 reveal">
                <div class="flex items-center gap-3 text-xs text-stone-400 mb-3">
                    <span class="text-terra-500 font-semibold">Season {{ $episode->season }}, Episode {{ $episode->number }}</span>
                    @if($episode->duration_minutes)
                        <span>&middot; {{ $episode->duration_minutes }} min</span>
                    @endif
                    <span>&middot; {{ \Carbon\Carbon::parse($episode->published_at)->format('M d, Y') }}</span>
                </div>
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-stone-900 mb-6">{{ $episode->title }}</h1>

                {{-- Player --}}
                <div class="bg-stone-900 rounded-xl p-6 mb-8">
                    <div class="flex items-center gap-4">
                        <button class="w-14 h-14 rounded-full bg-terra-500 text-white flex items-center justify-center hover:bg-terra-600 transition-colors shrink-0">
                            <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </button>
                        <div class="flex-1">
                            <div class="w-full h-1.5 bg-stone-700 rounded-full">
                                <div class="h-full w-0 bg-terra-500 rounded-full"></div>
                            </div>
                            <div class="flex justify-between text-xs text-stone-500 mt-1.5">
                                <span>0:00</span>
                                <span>{{ $episode->duration_minutes }}:00</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="text-stone-600 leading-relaxed space-y-4 mb-10">
                    @foreach(explode("\n", $episode->description) as $p)
                        <p>{{ $p }}</p>
                    @endforeach
                </div>

                {{-- Show Notes --}}
                @if($episode->show_notes)
                    <div class="border-t border-stone-200 pt-8">
                        <h2 class="font-serif text-xl font-bold text-stone-900 mb-4">Show Notes</h2>
                        <div class="text-stone-600 text-sm leading-relaxed space-y-3">
                            @foreach(explode("\n", $episode->show_notes) as $line)
                                @if(str_starts_with(trim($line), '-') || str_starts_with(trim($line), '•'))
                                    <p class="pl-4 border-l-2 border-stone-200">{{ ltrim(trim($line), '-•  ') }}</p>
                                @elseif(trim($line) !== '')
                                    <p>{{ $line }}</p>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="reveal" style="transition-delay: 150ms">
                <div class="sticky top-24 space-y-6">
                    <img src="{{ $episode->image }}" alt="{{ $episode->title }}" class="w-full aspect-square object-cover rounded-xl">

                    <div class="bg-white border border-stone-200 rounded-xl p-6">
                        <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-4">Listen On</h3>
                        <div class="space-y-3">
                            @foreach(['Apple Podcasts', 'Spotify', 'Google Podcasts', 'RSS Feed'] as $platform)
                                <a href="#" class="flex items-center justify-between py-2 text-sm text-stone-700 hover:text-terra-600 transition-colors">
                                    {{ $platform }}
                                    <svg class="w-4 h-4 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Other Episodes --}}
                    @if($otherEpisodes->count())
                        <div>
                            <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-4">More Episodes</h3>
                            <div class="space-y-3">
                                @foreach($otherEpisodes as $ep)
                                    <a href="{{ route('episode', $ep->slug) }}" class="block group">
                                        <p class="text-xs text-stone-400">S{{ $ep->season }}E{{ $ep->number }}</p>
                                        <p class="text-sm text-stone-700 font-medium group-hover:text-terra-600 transition-colors">{{ $ep->title }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
