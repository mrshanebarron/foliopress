@extends('layouts.app')
@section('title', 'Library')
@section('content')

{{-- Hero --}}
<section class="bg-stone-900 py-20 px-6">
    <div class="max-w-5xl mx-auto text-center reveal">
        <p class="text-terra-400 text-xs font-semibold uppercase tracking-[0.2em] mb-4">Poblenou, Barcelona</p>
        <h1 class="font-serif text-4xl md:text-5xl text-white mb-4">The Library</h1>
        <p class="text-stone-400 max-w-lg mx-auto">A reading room, a reference collection, and a place to slow down. Open Tuesday to Saturday, free to visit.</p>
    </div>
</section>

{{-- Info Grid --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <div class="reveal">
                <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=800&q=80" alt="Library interior" class="w-full aspect-[4/3] object-cover rounded-xl">
            </div>
            <div class="reveal" style="transition-delay: 150ms">
                <h2 class="font-serif text-2xl font-bold text-stone-900 mb-6">A Space for Books</h2>
                <p class="text-stone-600 leading-relaxed mb-6">Our library houses over 3,000 titles — artist books, photography monographs, design publications, critical writing, and independent zines from around the world. It&rsquo;s a working collection, meant to be handled, read, and referenced.</p>
                <p class="text-stone-600 leading-relaxed mb-8">The reading room is free and open to everyone. Pull books from the shelves, sit at the long table, stay as long as you want. Members get borrowing privileges and priority access to events.</p>

                <div class="bg-stone-50 rounded-xl p-6">
                    <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-4">Opening Hours</h3>
                    <dl class="space-y-2 text-sm">
                        @foreach([
                            ['Tuesday – Friday', '11:00 – 19:00'],
                            ['Saturday', '10:00 – 17:00'],
                            ['Sunday – Monday', 'Closed'],
                        ] as [$day, $hours])
                            <div class="flex justify-between">
                                <dt class="text-stone-600">{{ $day }}</dt>
                                <dd class="text-stone-900 font-medium">{{ $hours }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Collection Areas --}}
<section class="py-16 px-6 bg-stone-50 border-y border-stone-200">
    <div class="max-w-5xl mx-auto">
        <h2 class="font-serif text-2xl font-bold text-stone-900 mb-10 text-center reveal">The Collection</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['Photography', 'Monographs, photobooks, and documentary projects. Emphasis on European and Latin American photography.', '800+ titles'],
                ['Artist Books', 'Unique editions, multiples, and book-as-art objects. Includes our own publications and trades with other presses.', '400+ titles'],
                ['Design & Typography', 'Graphic design, type specimens, visual identity, and print culture. Reference and inspiration.', '350+ titles'],
                ['Critical Writing', 'Theory, essays, and cultural criticism. Art, architecture, urbanism, and the politics of publishing.', '500+ titles'],
                ['Zines & Small Press', 'Independent publications from Barcelona and beyond. Risograph, photocopied, hand-bound. The edges.', '600+ titles'],
                ['Children&rsquo;s & Illustrated', 'Picture books, illustrated non-fiction, and visual storytelling for all ages.', '350+ titles'],
            ] as $i => [$title, $desc, $count])
                <div class="bg-white rounded-xl p-6 reveal" style="transition-delay: {{ $i * 50 }}ms">
                    <h3 class="font-serif text-lg font-semibold text-stone-900 mb-2">{!! $title !!}</h3>
                    <p class="text-stone-500 text-sm leading-relaxed mb-3">{!! $desc !!}</p>
                    <span class="text-terra-500 text-xs font-semibold">{{ $count }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Membership --}}
<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-12 reveal">
            <h2 class="font-serif text-3xl font-bold text-stone-900 mb-3">Membership</h2>
            <p class="text-stone-500 max-w-md mx-auto">Support the library and get more from it. Three tiers, all with borrowing access.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['Reader', '€60/year', ['Borrow up to 2 books at a time', 'Member newsletter', 'Priority event registration', '10% shop discount']],
                ['Supporter', '€120/year', ['Borrow up to 5 books at a time', 'All Reader benefits', 'Access to reference collection', 'Invitation to member events', 'Name on supporter wall']],
                ['Patron', '€300/year', ['Unlimited borrowing', 'All Supporter benefits', 'Annual limited edition print', 'Studio visit with Folio Press team', 'Acknowledgement in publications']],
            ] as $i => [$name, $price, $perks])
                <div class="border {{ $i === 1 ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-200' }} rounded-xl p-8 reveal" style="transition-delay: {{ $i * 100 }}ms">
                    <h3 class="font-serif text-xl font-bold {{ $i === 1 ? 'text-white' : 'text-stone-900' }} mb-1">{{ $name }}</h3>
                    <p class="{{ $i === 1 ? 'text-terra-400' : 'text-terra-500' }} text-sm font-semibold mb-6">{{ $price }}</p>
                    <ul class="space-y-3">
                        @foreach($perks as $perk)
                            <li class="flex items-start gap-2 text-sm {{ $i === 1 ? 'text-stone-300' : 'text-stone-600' }}">
                                <svg class="w-4 h-4 {{ $i === 1 ? 'text-terra-400' : 'text-terra-500' }} mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                {{ $perk }}
                            </li>
                        @endforeach
                    </ul>
                    <button class="w-full mt-8 py-3 {{ $i === 1 ? 'bg-white text-stone-900 hover:bg-stone-100' : 'bg-stone-900 text-white hover:bg-stone-800' }} font-semibold rounded-lg transition-colors">
                        Join as {{ $name }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Visit --}}
<section class="py-16 px-6 bg-stone-900">
    <div class="max-w-3xl mx-auto text-center reveal">
        <h2 class="font-serif text-2xl text-white mb-3">Find Us</h2>
        <p class="text-stone-400 mb-2">Carrer de Pallars, 85 — Poblenou, Barcelona 08018</p>
        <p class="text-stone-500 text-sm">Metro: Poblenou (L4) · Bus: 192, V27</p>
    </div>
</section>

@endsection
