<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Candidate;
use App\Services\ImageOptimizerService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CandidateController extends Controller
{
    public function __construct(protected ImageOptimizerService $imageOptimizer) {}
    /**
     * Store a newly created candidate in storage.
     */
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'candidate_number' => 'required|integer',
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('event_categories', 'id')->where('event_id', $event->id),
            ],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'candidate_number', 'category_id', 'description']);
        $data['category_id'] = $request->filled('category_id') ? (int) $request->input('category_id') : null;
        $data['event_id'] = $event->id;

        // Process photo upload
        if ($request->hasFile('photo')) {
            $data['photo'] = $this->imageOptimizer->storeOptimized(
                $request->file('photo'),
                'uploads/candidates',
                800,
                82,
                5
            );
        }

        Candidate::create($data);

        return redirect()->route('cms.events.show', $event->id)->with('success', 'Kandidat berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the candidate.
     */
    public function edit(Candidate $candidate)
    {
        $candidate->load(['event.categories', 'category']);
        return view('cms.candidates.edit', compact('candidate'));
    }

    /**
     * Update the candidate.
     */
    public function update(Request $request, Candidate $candidate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'candidate_number' => 'required|integer',
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('event_categories', 'id')->where('event_id', $candidate->event_id),
            ],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'candidate_number', 'category_id', 'description']);
        $data['category_id'] = $request->filled('category_id') ? (int) $request->input('category_id') : null;

        // Remove photo if requested (revert to auto Event Logo + Team Name cover)
        if ($request->boolean('remove_photo') && !$request->hasFile('photo')) {
            if ($candidate->photo && file_exists(public_path($candidate->photo))) {
                @unlink(public_path($candidate->photo));
            }
            $data['photo'] = null;
        }

        // Process photo upload
        if ($request->hasFile('photo')) {
            // Delete old file if exists
            if ($candidate->photo && file_exists(public_path($candidate->photo))) {
                @unlink(public_path($candidate->photo));
            }

            $data['photo'] = $this->imageOptimizer->storeOptimized(
                $request->file('photo'),
                'uploads/candidates',
                800,
                82,
                5
            );
        }

        $candidate->update($data);

        return redirect()->route('cms.events.show', $candidate->event_id)->with('success', 'Kandidat berhasil diperbarui.');
    }

    /**
     * Delete the candidate.
     */
    public function destroy(Candidate $candidate)
    {
        $eventId = $candidate->event_id;

        // Delete photo
        if ($candidate->photo && file_exists(public_path($candidate->photo))) {
            @unlink(public_path($candidate->photo));
        }

        $candidate->delete();

        return redirect()->route('cms.events.show', $eventId)->with('success', 'Kandidat berhasil dihapus.');
    }
}
