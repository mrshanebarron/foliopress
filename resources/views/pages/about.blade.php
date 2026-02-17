@extends('layouts.app')
@section('title', 'About')
@section('content')

{{-- Hero --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <p class="text-terra-500 text-xs font-semibold uppercase tracking-[0.2em] mb-4">Est. 2019</p>
                <h1 class="font-serif text-4xl md:text-5xl font-bold text-stone-900 leading-tight mb-6">Books made with<br>intention</h1>
                <p class="text-stone-600 leading-relaxed mb-4">Folio Press is an independent publisher, library, and creative studio based in Poblenou, Barcelona. We make art books, host events, and provide editorial services for artists and organisations.</p>
                <p class="text-stone-600 leading-relaxed">Founded in 2019 by Marta Solé and Luca Ferri, we started with a single publication and a reading table in a shared workshop. Today we publish 6–8 titles a year, distribute for a dozen small presses, and run a public library with over 3,000 volumes.</p>
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800&q=80" alt="Folio Press studio" class="w-full aspect-[4/5] object-cover rounded-xl">
            </div>
        </div>
    </div>
</section>

{{-- Values --}}
<section class="py-16 px-6 bg-stone-900">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl text-white mb-10 reveal">What We Believe</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-10">
            @foreach([
                ['Books are objects', 'The way a book feels in your hands — its weight, texture, smell — is part of the reading experience. We treat production as a creative discipline, not an afterthought.'],
                ['Slow over fast', 'We publish fewer titles, better. Each project gets the time it needs. We don&rsquo;t chase trends or fill catalogues. If a book doesn&rsquo;t need to exist, we don&rsquo;t make it.'],
                ['Access matters', 'Our library is free to visit. Our events are affordable or free. We believe art books shouldn&rsquo;t only exist behind glass or in collectors&rsquo; shelves.'],
                ['Community first', 'We&rsquo;re part of Poblenou&rsquo;s creative ecosystem. We collaborate with local artists, share our space, and programme events that bring people together around books and making.'],
            ] as $i => [$title, $desc])
                <div class="reveal" style="transition-delay: {{ $i * 75 }}ms">
                    <h3 class="font-serif text-lg text-white mb-2">{{ $title }}</h3>
                    <p class="text-stone-400 text-sm leading-relaxed">{!! $desc !!}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Team --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-stone-900 mb-10 reveal">The Team</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach([
                ['Marta Solé', 'Founder & Publisher', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&q=80', 'Editorial direction, acquisitions, and the person who decides which books we make. Previously at Actar Publishers.'],
                ['Luca Ferri', 'Co-founder & Studio Director', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80', 'Design, production, and print management. Trained in graphic design at ELISAVA. Obsessed with paper.'],
                ['Núria Vidal', 'Library & Events', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&q=80', 'Runs the library, curates the collection, and programmes our lab events. Background in art history and librarianship.'],
                ['Tomàs Puig', 'Distribution & Sales', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80', 'Gets our books into bookshops across Europe. Manages online orders and art fair logistics.'],
                ['Ana Beltrán', 'Editorial Assistant', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&q=80', 'Text editing, proofreading, and project coordination. Fluent in Catalan, Spanish, and English.'],
                ['Marc Roca', 'Studio Assistant', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&q=80', 'Pre-press, scanning, colour correction, and print file preparation. Also runs our risograph.'],
            ] as $i => [$name, $role, $img, $bio])
                <div class="reveal" style="transition-delay: {{ $i * 50 }}ms">
                    <img src="{{ $img }}" alt="{{ $name }}" class="w-full aspect-[3/4] object-cover rounded-xl mb-4">
                    <h3 class="font-serif text-lg font-semibold text-stone-900">{{ $name }}</h3>
                    <p class="text-terra-500 text-xs font-semibold uppercase tracking-wider mt-0.5 mb-2">{{ $role }}</p>
                    <p class="text-stone-500 text-sm leading-relaxed">{{ $bio }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Numbers --}}
<section class="py-16 px-6 bg-stone-50 border-y border-stone-200">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach([
                ['40+', 'Titles Published'],
                ['3,000+', 'Library Volumes'],
                ['12', 'Distribution Partners'],
                ['150+', 'Events Since 2019'],
            ] as [$num, $label])
                <div class="reveal">
                    <p class="font-serif text-3xl font-bold text-stone-900">{{ $num }}</p>
                    <p class="text-stone-500 text-sm mt-1">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Stockists --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-stone-900 mb-8 text-center reveal">Find Our Books</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-y-4 gap-x-8 text-center text-sm text-stone-500">
            @foreach([
                'Printed Matter, New York',
                'Walther König, Cologne',
                'Librairie du Palais, Paris',
                'MACBA Bookshop, Barcelona',
                'Tate Modern Shop, London',
                'NAi Booksellers, Rotterdam',
                'Do You Read Me?!, Berlin',
                'Motto, Zurich',
            ] as $stockist)
                <p class="reveal">{{ $stockist }}</p>
            @endforeach
        </div>
    </div>
</section>

@endsection
