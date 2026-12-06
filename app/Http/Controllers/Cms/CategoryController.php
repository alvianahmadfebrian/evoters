<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Store a newly created category for an event.
     */
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        $slug = $this->generateUniqueSlug($event->id, $request->input('name'));

        $event->categories()->create([
            'name' => trim($request->input('name')),
            'slug' => $slug,
            'description' => $request->input('description'),
            'sort_order' => (int) ($request->input('sort_order') ?? ($event->categories()->count() + 1)),
        ]);

        return redirect()->route('cms.events.show', $event->id)->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Update an existing event category.
     */
    public function update(Request $request, EventCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        $name = trim($request->input('name'));
        $slug = $category->slug;
        if ($name !== $category->name) {
            $slug = $this->generateUniqueSlug($category->event_id, $name, $category->id);
        }

        $category->update([
            'name' => $name,
            'slug' => $slug,
            'description' => $request->input('description'),
            'sort_order' => (int) ($request->input('sort_order') ?? $category->sort_order),
        ]);

        return redirect()->route('cms.events.show', $category->event_id)->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Delete an event category (candidates remain intact as uncategorized).
     */
    public function destroy(EventCategory $category)
    {
        $eventId = $category->event_id;
        $category->delete();

        return redirect()->route('cms.events.show', $eventId)->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Generate a slug unique within the given event.
     */
    protected function generateUniqueSlug(int $eventId, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $counter = 1;

        while (
            EventCategory::where('event_id', $eventId)
                ->where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
