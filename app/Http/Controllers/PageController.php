<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PageController extends Controller
{
    public function home()
    {
        $featuredBooks = DB::table('books')->where('featured', true)->where('category', 'book')->orderBy('sort_order')->limit(4)->get();
        $upcomingEvents = DB::table('events')->where('starts_at', '>', now())->orderBy('starts_at')->limit(3)->get();
        $latestEpisode = DB::table('episodes')->orderByDesc('published_at')->first();
        return view('pages.home', compact('featuredBooks', 'upcomingEvents', 'latestEpisode'));
    }

    public function shop()
    {
        $books = DB::table('books')->where('category', 'book')->orderByDesc('year')->orderBy('sort_order')->get();
        $merchandise = DB::table('books')->where('category', 'merchandise')->orderBy('sort_order')->get();
        $featured = DB::table('books')->where('featured', true)->where('category', 'book')->first();
        return view('pages.shop', compact('books', 'merchandise', 'featured'));
    }

    public function book(string $slug)
    {
        $book = DB::table('books')->where('slug', $slug)->firstOrFail();
        $related = DB::table('books')
            ->where('id', '!=', $book->id)
            ->where('category', 'book')
            ->inRandomOrder()
            ->limit(3)
            ->get();
        return view('pages.book', compact('book', 'related'));
    }

    public function lab()
    {
        $upcoming = DB::table('events')->where('starts_at', '>', now())->orderBy('starts_at')->get();
        $current = DB::table('events')
            ->where('starts_at', '<=', now())
            ->where(function ($q) { $q->where('ends_at', '>=', now())->orWhereNull('ends_at'); })
            ->get();
        $past = DB::table('events')->where('ends_at', '<', now())->orderByDesc('starts_at')->limit(6)->get();
        return view('pages.lab', compact('upcoming', 'current', 'past'));
    }

    public function event(string $slug)
    {
        $event = DB::table('events')->where('slug', $slug)->firstOrFail();
        return view('pages.event', compact('event'));
    }

    public function services()
    {
        return view('pages.services');
    }

    public function podcast()
    {
        $episodes = DB::table('episodes')->orderByDesc('published_at')->get();
        return view('pages.podcast', compact('episodes'));
    }

    public function episode(string $slug)
    {
        $episode = DB::table('episodes')->where('slug', $slug)->firstOrFail();
        $otherEpisodes = DB::table('episodes')->where('id', '!=', $episode->id)->orderByDesc('published_at')->limit(3)->get();
        return view('pages.episode', compact('episode', 'otherEpisodes'));
    }

    public function library()
    {
        $newArrivals = DB::table('books')->orderByDesc('created_at')->limit(4)->get();
        $exhibitions = DB::table('events')
            ->whereIn('type', ['reading_room', 'exhibition'])
            ->where(function ($q) { $q->where('ends_at', '>=', now())->orWhereNull('ends_at'); })
            ->get();
        return view('pages.library', compact('newArrivals', 'exhibitions'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
