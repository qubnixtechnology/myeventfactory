<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventPage;

class EventPageController extends Controller
{
    /**
     * List all event pages.
     */
    public function index()
    {
        $pages = EventPage::orderBy('type')->get();
        return view('backend.event.index', compact('pages'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $types = EventPage::types();
        // Exclude already-created types
        $usedTypes = EventPage::pluck('type')->toArray();
        $availableTypes = array_diff_key($types, array_flip($usedTypes));
        return view('backend.event.create', compact('availableTypes'));
    }

    /**
     * Store a new event page.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type'        => 'required|string|unique:event_pages,type',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'hero_image'  => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $page = new EventPage();
        $page->type        = $request->type;
        $page->title       = $request->title;
        $page->description = $request->description;
        $page->hero_image  = $request->hero_image;
        $page->status      = $request->status;

        // Parse packages
        $page->packages = $this->parsePackages($request);

        // Parse gallery
        $page->gallery = $this->parseGallery($request);

        // Parse testimonials
        $page->testimonials = $this->parseTestimonials($request);

        $page->save();

        request()->session()->flash('success', 'Event page created successfully!');
        return redirect()->route('event-pages.index');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $page  = EventPage::findOrFail($id);
        $types = EventPage::types();
        return view('backend.event.edit', compact('page', 'types'));
    }

    /**
     * Update event page.
     */
    public function update(Request $request, $id)
    {
        $page = EventPage::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'hero_image'  => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $page->title       = $request->title;
        $page->description = $request->description;
        $page->hero_image  = $request->hero_image;
        $page->status      = $request->status;

        $page->packages    = $this->parsePackages($request);
        $page->gallery     = $this->parseGallery($request);
        $page->testimonials = $this->parseTestimonials($request);

        $page->save();

        request()->session()->flash('success', 'Event page updated successfully!');
        return redirect()->route('event-pages.index');
    }

    /**
     * Delete event page.
     */
    public function destroy($id)
    {
        $page = EventPage::findOrFail($id);
        $page->delete();
        request()->session()->flash('success', 'Event page deleted.');
        return redirect()->route('event-pages.index');
    }

    // ────────────────────────────────────────────────────────────────────────
    // Helpers
    // ────────────────────────────────────────────────────────────────────────

    private function parsePackages(Request $request): array
    {
        $packages = [];
        if ($request->has('pkg_title')) {
            foreach ($request->pkg_title as $i => $title) {
                if (empty($title)) continue;
                $packages[] = [
                    'title'       => $title,
                    'subtitle'    => $request->pkg_subtitle[$i] ?? '',
                    'description' => $request->pkg_description[$i] ?? '',
                    'price'       => $request->pkg_price[$i] ?? '',
                    'features'    => array_filter(
                        array_map('trim', explode("\n", $request->pkg_features[$i] ?? ''))
                    ),
                ];
            }
        }
        return $packages;
    }

    private function parseGallery(Request $request): array
    {
        $gallery = [];
        if ($request->has('gallery_image')) {
            foreach ($request->gallery_image as $i => $image) {
                if (empty($image)) continue;
                $gallery[] = [
                    'image'    => $image,
                    'title'    => $request->gallery_title[$i] ?? '',
                    'subtitle' => $request->gallery_subtitle[$i] ?? '',
                ];
            }
        }
        return $gallery;
    }

    private function parseTestimonials(Request $request): array
    {
        $testimonials = [];
        if ($request->has('test_name')) {
            foreach ($request->test_name as $i => $name) {
                if (empty($name)) continue;
                $testimonials[] = [
                    'name'     => $name,
                    'location' => $request->test_location[$i] ?? '',
                    'comment'  => $request->test_comment[$i] ?? '',
                    'rating'   => (int)($request->test_rating[$i] ?? 5),
                ];
            }
        }
        return $testimonials;
    }
}
