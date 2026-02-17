@extends('layouts.app')
@section('title', 'Services')
@section('content')

<section class="pt-10 pb-6 px-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="font-serif text-4xl font-bold text-stone-900 mb-2">Services & Studio</h1>
        <p class="text-stone-500 text-sm max-w-lg">We help artists, photographers, and organisations make their books. From concept to printed object.</p>
    </div>
</section>

{{-- Services Grid --}}
<section class="px-6 pb-20">
    <div class="max-w-5xl mx-auto space-y-16">
        @foreach([
            [
                'Editorial Consultancy',
                'We work with you from the earliest stages — sequencing, editing, pacing. Whether it&rsquo;s a monograph, a catalogue, or a zine, we help shape the narrative arc of your book before a single page is designed.',
                ['Manuscript and image editing', 'Sequence development', 'Text commissioning and editing', 'Project scoping and budgeting'],
                'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=800&q=80',
            ],
            [
                'Design & Production',
                'Books are physical objects. We obsess over paper weight, binding, typography, and colour reproduction. Our studio handles design, pre-press, and print management with carefully selected printers in Barcelona, Italy, and the UK.',
                ['Book design and layout', 'Typography and grid systems', 'Paper and material selection', 'Print management and quality control'],
                'https://images.unsplash.com/photo-1553729784-e91953dec042?w=800&q=80',
            ],
            [
                'Distribution & Sales',
                'Getting books into the world is as important as making them. We distribute through our shop, direct partnerships with bookstores across Europe, and selected online channels. We also handle fulfilment for small publishers.',
                ['European distribution network', 'Direct-to-bookstore partnerships', 'Online sales and fulfilment', 'Art fair and book fair representation'],
                'https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800&q=80',
            ],
            [
                'Curatorial & Programming',
                'Our lab programme brings books into conversation with other forms. We curate exhibitions, design workshop series, and develop programming for institutions, galleries, and festivals.',
                ['Exhibition design and curation', 'Workshop and event programming', 'Institutional consulting', 'Festival and fair curation'],
                'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=800&q=80',
            ],
        ] as $i => [$title, $desc, $bullets, $img])
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center reveal {{ $i % 2 === 1 ? 'lg:direction-rtl' : '' }}">
                <div class="{{ $i % 2 === 1 ? 'lg:order-2' : '' }}">
                    <img src="{{ $img }}" alt="{{ $title }}" class="w-full aspect-[4/3] object-cover rounded-xl">
                </div>
                <div class="{{ $i % 2 === 1 ? 'lg:order-1' : '' }}">
                    <span class="text-terra-500 text-xs font-semibold uppercase tracking-widest">0{{ $i + 1 }}</span>
                    <h3 class="font-serif text-2xl font-bold text-stone-900 mt-2 mb-4">{{ $title }}</h3>
                    <p class="text-stone-600 leading-relaxed mb-6">{!! $desc !!}</p>
                    <ul class="space-y-2">
                        @foreach($bullets as $b)
                            <li class="flex items-start gap-2 text-sm text-stone-500">
                                <span class="w-1 h-1 rounded-full bg-terra-500 mt-2 shrink-0"></span>
                                {{ $b }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Process --}}
<section class="py-20 px-6 bg-stone-900">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-3xl text-white mb-12 text-center reveal">How We Work</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @foreach([
                ['Conversation', 'We start by listening. What is this book? Who is it for? What does it need to feel like in someone&rsquo;s hands?'],
                ['Development', 'We shape the project together — editing, sequencing, designing. Iterative, honest, collaborative.'],
                ['Production', 'We manage every detail from pre-press to delivery. Paper tests, colour proofs, binding samples.'],
                ['Launch', 'We bring the book into the world — through our shop, distribution network, events, and press.'],
            ] as $i => [$title, $desc])
                <div class="reveal" style="transition-delay: {{ $i * 100 }}ms">
                    <span class="text-terra-400 text-xs font-mono font-semibold">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="font-serif text-lg text-white mt-2 mb-3">{{ $title }}</h3>
                    <p class="text-stone-400 text-sm leading-relaxed">{!! $desc !!}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 px-6">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-serif text-3xl font-bold text-stone-900 mb-4">Have a project in mind?</h2>
        <p class="text-stone-500 mb-8">We take on a limited number of projects each year. Tell us about yours.</p>
        <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-stone-900 text-white font-semibold rounded-lg hover:bg-stone-800 transition-colors">Start a Conversation</a>
    </div>
</section>

@endsection
