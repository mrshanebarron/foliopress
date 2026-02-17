@extends('layouts.app')
@section('title', 'Contact')
@section('content')

<section class="py-20 px-6">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            {{-- Form --}}
            <div class="reveal">
                <h1 class="font-serif text-4xl font-bold text-stone-900 mb-2">Get in Touch</h1>
                <p class="text-stone-500 text-sm mb-8">Whether you have a book project, want to stock our titles, or just want to say hello.</p>

                <form class="space-y-5" x-data="{ submitted: false }" @submit.prevent="submitted = true">
                    <div x-show="!submitted">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2">Name</label>
                                <input type="text" class="w-full px-4 py-3 border border-stone-200 rounded-lg text-sm focus:outline-none focus:border-stone-400 transition-colors" placeholder="Your name">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2">Email</label>
                                <input type="email" class="w-full px-4 py-3 border border-stone-200 rounded-lg text-sm focus:outline-none focus:border-stone-400 transition-colors" placeholder="you@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2">Subject</label>
                            <select class="w-full px-4 py-3 border border-stone-200 rounded-lg text-sm text-stone-600 focus:outline-none focus:border-stone-400 transition-colors bg-white">
                                <option>General Enquiry</option>
                                <option>Book Project / Editorial Services</option>
                                <option>Distribution / Wholesale</option>
                                <option>Press / Review Copies</option>
                                <option>Events / Programming</option>
                                <option>Library / Membership</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-500 uppercase tracking-wider mb-2">Message</label>
                            <textarea rows="5" class="w-full px-4 py-3 border border-stone-200 rounded-lg text-sm focus:outline-none focus:border-stone-400 transition-colors resize-none" placeholder="Tell us about your project or question..."></textarea>
                        </div>
                        <button type="submit" class="px-8 py-3 bg-stone-900 text-white font-semibold rounded-lg hover:bg-stone-800 transition-colors">Send Message</button>
                    </div>

                    <div x-show="submitted" x-cloak class="py-12 text-center">
                        <div class="w-16 h-16 rounded-full bg-stone-100 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-terra-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </div>
                        <h3 class="font-serif text-xl font-bold text-stone-900 mb-2">Message sent</h3>
                        <p class="text-stone-500 text-sm">We typically respond within 2 working days.</p>
                    </div>
                </form>
            </div>

            {{-- Info --}}
            <div class="reveal" style="transition-delay: 150ms">
                <div class="sticky top-24 space-y-8">
                    <div>
                        <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Visit</h3>
                        <p class="text-stone-900 font-medium">Folio Press</p>
                        <p class="text-stone-600 text-sm mt-1">Carrer de Pallars, 85<br>08018 Barcelona, Spain</p>
                        <p class="text-stone-500 text-sm mt-2">Tuesday – Friday: 11:00 – 19:00<br>Saturday: 10:00 – 17:00</p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Email</h3>
                        <p class="text-stone-600 text-sm">
                            General: <span class="text-stone-900">hello@foliopress.cat</span><br>
                            Orders: <span class="text-stone-900">orders@foliopress.cat</span><br>
                            Press: <span class="text-stone-900">press@foliopress.cat</span>
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Phone</h3>
                        <p class="text-stone-600 text-sm">+34 93 XXX XX XX</p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">Follow</h3>
                        <div class="flex gap-4">
                            @foreach(['Instagram', 'Twitter', 'Spotify'] as $social)
                                <a href="#" class="text-sm text-stone-500 hover:text-terra-600 transition-colors">{{ $social }}</a>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-stone-50 rounded-xl p-6">
                        <h3 class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">For Trade</h3>
                        <p class="text-stone-600 text-sm leading-relaxed">Bookshops and institutions: we offer trade terms on all our titles and distributed publishers. Email orders@foliopress.cat with your account details for our current catalogue and price list.</p>
                    </div>

                    {{-- Map placeholder --}}
                    <div class="aspect-[4/3] bg-stone-100 rounded-xl overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1583422409516-2895a77efded?w=800&q=80" alt="Barcelona, Poblenou" class="w-full h-full object-cover opacity-75">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
