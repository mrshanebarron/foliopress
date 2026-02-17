<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FolioPressSeeder extends Seeder
{
    public function run(): void
    {
        // Books
        $books = [
            [
                'slug' => 'atlas-of-forgotten-spaces',
                'title' => 'Atlas of Forgotten Spaces',
                'author' => 'Marina Solà',
                'description' => 'A photographic journey through abandoned industrial sites across the Mediterranean, revealing beauty in decay and the stories architecture tells when people leave. 148 full-colour plates shot over seven years.',
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=600&q=80',
                'publisher' => 'Folio Press',
                'isbn' => '978-84-1234-001-2',
                'year' => 2025,
                'pages' => 224,
                'dimensions' => '280 × 240 mm',
                'type' => 'published',
                'category' => 'book',
                'price_trade' => 42.00,
                'price_special' => 85.00,
                'featured' => true,
                'sort_order' => 0,
            ],
            [
                'slug' => 'colour-theory-in-practice',
                'title' => 'Colour Theory in Practice',
                'author' => 'Dr. Elias Roth',
                'description' => 'A definitive guide to understanding colour relationships in contemporary art and design. Combines theory with 200+ visual examples from working studios across Europe.',
                'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=600&q=80',
                'publisher' => 'Folio Press',
                'isbn' => '978-84-1234-002-9',
                'year' => 2024,
                'pages' => 312,
                'dimensions' => '250 × 200 mm',
                'type' => 'published',
                'category' => 'book',
                'price_trade' => 38.00,
                'price_special' => 72.00,
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'the-printed-garden',
                'title' => 'The Printed Garden',
                'author' => 'Yuki Tanaka & Pere Mas',
                'description' => 'Botanical illustration meets risograph printing in this collaborative work exploring the intersection of traditional craft and modern reproduction techniques.',
                'image' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=600&q=80',
                'publisher' => 'Folio Press',
                'isbn' => '978-84-1234-003-6',
                'year' => 2025,
                'pages' => 168,
                'dimensions' => '300 × 220 mm',
                'type' => 'published',
                'category' => 'book',
                'price_trade' => 35.00,
                'price_special' => null,
                'featured' => false,
                'sort_order' => 2,
            ],
            [
                'slug' => 'brutalist-barcelona',
                'title' => 'Brutalist Barcelona',
                'author' => 'Laia Font',
                'description' => 'The first comprehensive survey of Brutalist architecture in Barcelona. 96 buildings documented through original photography and archival material, challenging the city\'s reputation as solely Modernista.',
                'image' => 'https://images.unsplash.com/photo-1524578271613-d550eacf6090?w=600&q=80',
                'publisher' => 'Folio Press',
                'isbn' => '978-84-1234-004-3',
                'year' => 2024,
                'pages' => 288,
                'dimensions' => '320 × 240 mm',
                'type' => 'published',
                'category' => 'book',
                'price_trade' => 55.00,
                'price_special' => 120.00,
                'has_pdf' => true,
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'studio-conversations',
                'title' => 'Studio Conversations',
                'author' => 'Ed. Anna Vidal',
                'description' => 'Intimate interviews and studio visits with 24 contemporary artists working in Barcelona. Photography by Marc Serra.',
                'image' => 'https://images.unsplash.com/photo-1589998059171-988d887df646?w=600&q=80',
                'publisher' => 'Folio Press',
                'isbn' => '978-84-1234-005-0',
                'year' => 2023,
                'pages' => 196,
                'dimensions' => '240 × 170 mm',
                'type' => 'published',
                'category' => 'book',
                'price_trade' => 28.00,
                'price_special' => null,
                'featured' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'paper-topographies',
                'title' => 'Paper Topographies',
                'author' => 'Tomàs Brull',
                'description' => 'An exploration of paper as landscape — sculptural works, cut pieces, and layered constructions that transform flat sheets into three-dimensional terrains.',
                'image' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=600&q=80',
                'publisher' => 'Verlag der Buchhandlung',
                'isbn' => '978-3-7913-8765-4',
                'year' => 2024,
                'pages' => 144,
                'dimensions' => '260 × 210 mm',
                'type' => 'distributed',
                'category' => 'book',
                'price_trade' => 32.00,
                'price_special' => null,
                'featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'folio-tote-natural',
                'title' => 'Folio Press Tote — Natural',
                'author' => 'Folio Press',
                'description' => 'Heavyweight organic cotton tote with screen-printed Folio Press logotype. Reinforced handles. Made in Barcelona.',
                'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?w=600&q=80',
                'publisher' => 'Folio Press',
                'year' => 2025,
                'type' => 'published',
                'category' => 'merchandise',
                'price_trade' => 18.00,
                'sort_order' => 10,
            ],
            [
                'slug' => 'forgotten-spaces-poster',
                'title' => 'Atlas of Forgotten Spaces — Limited Poster',
                'author' => 'Marina Solà',
                'description' => 'Giclée print on Hahnemühle Photo Rag. Edition of 100, signed and numbered. Image: Abandoned cement factory, Mallorca.',
                'image' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=600&q=80',
                'publisher' => 'Folio Press',
                'year' => 2025,
                'type' => 'published',
                'category' => 'merchandise',
                'price_trade' => 65.00,
                'sort_order' => 11,
            ],
        ];

        foreach ($books as $book) {
            DB::table('books')->insert(array_merge([
                'isbn' => null, 'pages' => null, 'dimensions' => null,
                'has_pdf' => false, 'featured' => false, 'in_stock' => true,
                'price_special' => null,
            ], $book, [
                'created_at' => now()->subDays(rand(5, 200)),
                'updated_at' => now(),
            ]));
        }

        // Events
        $events = [
            [
                'slug' => 'risograph-workshop-march',
                'title' => 'Risograph Printing Workshop',
                'description' => 'Learn the fundamentals of risograph printing in our studio. Two-colour printing, paper selection, registration techniques. Leave with your own printed edition. All materials provided.',
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=600&q=80',
                'type' => 'workshop',
                'starts_at' => Carbon::now()->addDays(14)->setHour(10),
                'ends_at' => Carbon::now()->addDays(14)->setHour(17),
                'capacity' => 12,
                'registered' => 8,
                'price' => 95.00,
                'free' => false,
            ],
            [
                'slug' => 'book-binding-basics',
                'title' => 'Introduction to Book Binding',
                'description' => 'A hands-on workshop covering three binding methods: saddle stitch, perfect binding, and Japanese stab binding. Suitable for beginners. Take home three completed books.',
                'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=600&q=80',
                'type' => 'workshop',
                'starts_at' => Carbon::now()->addDays(28)->setHour(11),
                'ends_at' => Carbon::now()->addDays(28)->setHour(16),
                'capacity' => 10,
                'registered' => 3,
                'price' => 75.00,
                'free' => false,
            ],
            [
                'slug' => 'marina-sola-signing',
                'title' => 'Book Signing: Marina Solà — Atlas of Forgotten Spaces',
                'description' => 'Join us for the Barcelona launch of Atlas of Forgotten Spaces. Marina will present the project, sign copies, and share stories from seven years of photographing abandoned Mediterranean architecture.',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
                'type' => 'activation',
                'starts_at' => Carbon::now()->addDays(7)->setHour(19),
                'ends_at' => Carbon::now()->addDays(7)->setHour(21),
                'capacity' => 60,
                'registered' => 42,
                'free' => true,
            ],
            [
                'slug' => 'reading-room-brutalism',
                'title' => 'Reading Room: Brutalism & the Mediterranean',
                'description' => 'A curated selection of books, magazines, and ephemera exploring Brutalist architecture around the Mediterranean. Open to all library members and day pass holders.',
                'image' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=600&q=80',
                'type' => 'reading_room',
                'starts_at' => Carbon::now()->subDays(5)->setHour(10),
                'ends_at' => Carbon::now()->addDays(60)->setHour(18),
                'free' => true,
            ],
            [
                'slug' => 'exhibition-paper-topographies',
                'title' => 'Exhibition: Paper Topographies — Tomàs Brull',
                'description' => 'Original sculptural works from the Paper Topographies series. 14 pieces exploring paper as landscape, accompanied by process documentation and a specially commissioned film.',
                'image' => 'https://images.unsplash.com/photo-1531058020387-3be344556be6?w=600&q=80',
                'type' => 'exhibition',
                'starts_at' => Carbon::now()->subDays(10)->setHour(10),
                'ends_at' => Carbon::now()->addDays(45)->setHour(18),
                'free' => true,
            ],
            [
                'slug' => 'community-zine-fair',
                'title' => 'Barcelona Independent Zine Fair',
                'description' => 'Our annual celebration of independent publishing. 40+ makers, live printing demos, workshops, and food. Free entry. Submissions for stall holders now closed.',
                'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=600&q=80',
                'type' => 'community',
                'starts_at' => Carbon::now()->subDays(60)->setHour(10),
                'ends_at' => Carbon::now()->subDays(59)->setHour(20),
                'capacity' => 500,
                'registered' => 487,
                'free' => true,
            ],
        ];

        foreach ($events as $event) {
            DB::table('events')->insert(array_merge([
                'capacity' => null, 'registered' => 0, 'price' => null, 'free' => false,
            ], $event, [
                'created_at' => now()->subDays(rand(10, 90)),
                'updated_at' => now(),
            ]));
        }

        // Podcast episodes
        $episodes = [
            [
                'slug' => 'making-books-that-matter',
                'title' => 'Making Books That Matter',
                'description' => 'We sit down with independent publishers from Barcelona, Berlin, and Tokyo to discuss what makes a physical book worth making in 2025.',
                'show_notes' => "In this episode we speak with three publishers about the economics, craft, and philosophy of independent book publishing.\n\nGuests:\n- Clara Valls, Folio Press (Barcelona)\n- Johannes Hoff, Spector Books (Berlin)\n- Keiko Mura, Utrecht (Tokyo)\n\nTopics covered:\n- The economics of short-run art books\n- Finding your audience without Amazon\n- Paper selection and its emotional impact\n- Why physical books are more relevant than ever",
                'image' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=600&q=80',
                'duration_minutes' => 48,
                'season' => 2,
                'number' => 1,
                'published_at' => Carbon::now()->subDays(10)->toDateString(),
            ],
            [
                'slug' => 'colour-and-emotion',
                'title' => 'Colour and Emotion: A Conversation with Elias Roth',
                'description' => 'Dr. Elias Roth discusses the science behind colour perception, how culture shapes our response to colour, and the research behind his new book.',
                'show_notes' => "Dr. Roth has spent 20 years researching colour perception. His new book, Colour Theory in Practice, bridges the gap between scientific understanding and artistic application.\n\nTopics:\n- Why blue reads differently in Barcelona and Stockholm\n- The Pantone industrial complex\n- Teaching colour to designers who think they already understand it\n- Favourite colour? It's complicated.",
                'image' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=600&q=80',
                'duration_minutes' => 37,
                'season' => 2,
                'number' => 2,
                'published_at' => Carbon::now()->subDays(24)->toDateString(),
            ],
            [
                'slug' => 'architecture-of-abandoned-spaces',
                'title' => 'The Architecture of Abandoned Spaces',
                'description' => 'Marina Solà takes us through seven years of photographing decay across the Mediterranean — the logistics, the danger, and the unexpected beauty.',
                'show_notes' => "Marina's project began as a weekend hobby and became a seven-year obsession. She's broken into over 200 sites across Spain, Italy, Greece, and Turkey.\n\nTopics:\n- How to photograph a building that's actively collapsing\n- The ethical questions of ruin photography\n- What abandoned architecture reveals about economic history\n- The cement factory that changed everything",
                'image' => 'https://images.unsplash.com/photo-1501769752-a6d1f98ab589?w=600&q=80',
                'duration_minutes' => 55,
                'season' => 1,
                'number' => 8,
                'published_at' => Carbon::now()->subDays(45)->toDateString(),
            ],
        ];

        foreach ($episodes as $ep) {
            DB::table('episodes')->insert(array_merge([
                'audio_url' => null, 'external_url' => null, 'transcript' => null,
            ], $ep, [
                'created_at' => Carbon::parse($ep['published_at']),
                'updated_at' => now(),
            ]));
        }
    }
}
