<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;

class QrGeneratorController extends Controller
{
    /**
     * Display the branded eVoters QR Code Generator tool.
     */
    public function index()
    {
        $events = Event::with([
            'categories' => fn($q) => $q->orderBy('sort_order')->orderBy('name'),
            'candidates' => fn($q) => $q->with('category:id,name,slug')->orderBy('category_id')->orderBy('candidate_number'),
        ])->orderByDesc('created_at')->get();

        $eventsPayload = $events->map(function (Event $event) {
            return [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'vote_url' => route('event.show', $event->slug),
                'results_url' => route('event.results', $event->slug),
                'categories' => $event->categories->map(fn($cat) => [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'slug' => $cat->slug,
                    'results_url' => route('event.results.category', ['slug' => $event->slug, 'categorySlug' => $cat->slug]),
                ])->values()->all(),
                'candidates' => $event->candidates->map(fn($cand) => [
                    'id' => $cand->id,
                    'number' => sprintf('%02d', $cand->candidate_number),
                    'name' => $cand->name,
                    'category_name' => $cand->category?->name,
                    'vote_url' => route('event.candidate.vote', ['slug' => $event->slug, 'candidate' => $cand->id]),
                ])->values()->all(),
            ];
        })->values()->all();

        $staticPages = [
            ['label' => 'Halaman Beranda (eVoters.id)', 'url' => route('home')],
            ['label' => 'Daftar Semua Event Voting', 'url' => route('events.list')],
            ['label' => 'Portal Berita eVoters', 'url' => route('news.index')],
        ];

        return view('cms.qr-generator', compact('events', 'eventsPayload', 'staticPages'));
    }
}
