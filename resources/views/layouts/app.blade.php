<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Folio Press') — Folio Press, Barcelona</title>
    <meta name="description" content="Independent art book publisher based in Barcelona. Books, exhibitions, workshops, podcast, and a reading library.">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        stone: { 50: '#fafaf9', 100: '#f5f5f4', 150: '#eeeeec', 200: '#e7e5e4', 800: '#292524', 900: '#1c1917', 950: '#0c0a09' },
                        terra: { 50: '#fdf4f3', 100: '#fce7e4', 400: '#d97356', 500: '#c25d3f', 600: '#a64b32', 700: '#8b3d29' },
                    },
                    fontFamily: {
                        serif: ['EB Garamond', 'Georgia', 'serif'],
                        sans: ['Space Grotesk', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .reveal { opacity: 0; transform: translateY(16px); transition: opacity 0.5s ease, transform 0.5s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="bg-stone-50 font-sans text-stone-800 antialiased" x-data="{ mobileNav: false }">

{{-- Navigation --}}
<nav class="bg-white border-b border-stone-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="font-serif text-2xl font-bold tracking-tight text-stone-900">Folio Press</span>
        </a>

        <div class="hidden lg:flex items-center gap-7 text-sm font-medium text-stone-500">
            <a href="{{ route('shop') }}" class="hover:text-stone-900 transition-colors">Shop</a>
            <a href="{{ route('lab') }}" class="hover:text-stone-900 transition-colors">Lab</a>
            <a href="{{ route('services') }}" class="hover:text-stone-900 transition-colors">Studio</a>
            <a href="{{ route('podcast') }}" class="hover:text-stone-900 transition-colors">Podcast</a>
            <a href="{{ route('library') }}" class="hover:text-stone-900 transition-colors">Library</a>
            <a href="{{ route('about') }}" class="hover:text-stone-900 transition-colors">About</a>
            <a href="{{ route('contact') }}" class="hover:text-stone-900 transition-colors">Contact</a>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('shop') }}" class="hidden lg:flex items-center gap-1.5 text-stone-500 hover:text-stone-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            </a>
            <button @click="mobileNav = !mobileNav" class="lg:hidden p-1 text-stone-600">
                <svg x-show="!mobileNav" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                <svg x-show="mobileNav" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <div x-show="mobileNav" x-cloak x-transition class="lg:hidden bg-white border-t border-stone-100 px-6 py-4 space-y-3">
        @foreach([
            ['shop', 'Shop'], ['lab', 'Lab'], ['services', 'Studio'],
            ['podcast', 'Podcast'], ['library', 'Library'], ['about', 'About'], ['contact', 'Contact'],
        ] as [$r, $label])
            <a href="{{ route($r) }}" class="block text-stone-700 font-medium py-1">{{ $label }}</a>
        @endforeach
    </div>
</nav>

@yield('content')

{{-- Footer --}}
<footer class="bg-stone-900 text-stone-300 pt-16 pb-8 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <div>
                <span class="font-serif text-xl font-bold text-white block mb-3">Folio Press</span>
                <p class="text-stone-400 text-sm leading-relaxed">Independent art book publisher, library, and creative studio based in Barcelona since 2019.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Explore</h4>
                <div class="space-y-2 text-sm">
                    <a href="{{ route('shop') }}" class="block hover:text-white transition-colors">Shop</a>
                    <a href="{{ route('lab') }}" class="block hover:text-white transition-colors">Lab & Events</a>
                    <a href="{{ route('podcast') }}" class="block hover:text-white transition-colors">Podcast</a>
                    <a href="{{ route('library') }}" class="block hover:text-white transition-colors">Library</a>
                </div>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Visit</h4>
                <div class="text-sm space-y-1">
                    <p>Carrer de Pallars, 85</p>
                    <p>08018 Barcelona, Spain</p>
                    <p class="pt-2">Tue–Sat: 10:00–19:00</p>
                    <p>Sun–Mon: Closed</p>
                </div>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Newsletter</h4>
                <p class="text-sm mb-3">New releases, events, and studio dispatches. Monthly.</p>
                <div class="flex gap-2" x-data="{ subscribed: false }">
                    <input x-show="!subscribed" type="email" placeholder="your@email.com" class="flex-1 px-3 py-2 bg-stone-800 border border-stone-700 rounded text-sm text-white placeholder-stone-500 focus:border-terra-500 outline-none">
                    <button x-show="!subscribed" @click="subscribed = true" class="px-3 py-2 bg-terra-600 text-white text-sm font-semibold rounded hover:bg-terra-700 transition-colors">Join</button>
                    <p x-show="subscribed" x-cloak class="text-terra-400 text-sm py-2">Subscribed!</p>
                </div>
            </div>
        </div>
        <div class="border-t border-stone-800 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-stone-500 text-xs">
            <p>&copy; {{ date('Y') }} Folio Press. All rights reserved.</p>
            <div class="flex gap-4">
                @foreach(['Instagram', 'Twitter', 'Spotify'] as $social)
                    <a href="#" class="hover:text-white transition-colors">{{ $social }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); } });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    });
</script>
@stack('scripts')
</body>
</html>
