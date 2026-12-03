<?php

namespace App\Http\Controllers;

use App\Models\EventSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPortalController extends Controller
{
    /**
     * Display the BePart Admin Portal dashboard.
     */
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'all');
        $typeFilter = (string) $request->query('type', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = EventSubmission::query()->latest();

        if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        if (in_array($typeFilter, ['event', 'volunteer'], true)) {
            $query->where('type', $typeFilter);
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('organizer', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $submissions = $query->get();

        $stats = [
            'total' => EventSubmission::query()->count(),
            'pending' => EventSubmission::query()->where('status', 'pending')->count(),
            'approved' => EventSubmission::query()->where('status', 'approved')->count(),
            'rejected' => EventSubmission::query()->where('status', 'rejected')->count(),
        ];

        return view('admin.dashboard', [
            'submissions' => $submissions,
            'stats' => $stats,
            'statusFilter' => $statusFilter,
            'typeFilter' => $typeFilter,
            'search' => $search,
            'catalogEventsCount' => EventSubmission::query()->where('type', 'event')->where('status', 'approved')->count(),
            'catalogExperiencesCount' => EventSubmission::query()->where('type', 'volunteer')->where('status', 'approved')->count(),
        ]);
    }

    /**
     * Store a new event or volunteer submission from the public modal.
     */
    public function storeSubmission(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:event,volunteer'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'organizer' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'thumbnail_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg,avif', 'max:10240'],
            'thumbnail_url' => ['nullable', 'string', 'max:1000'],
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug.'-'.Str::lower(Str::random(4));
        $thumbnailPath = $this->handleThumbnailUpload($request);

        EventSubmission::query()->create([
            'type' => $validated['type'],
            'slug' => $slug,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'organizer' => $validated['organizer'],
            'event_date' => $validated['event_date'],
            'event_time' => '09.00 - 17.00 WIB',
            'location' => $validated['location'],
            'price' => $validated['price'],
            'contact' => $validated['contact'],
            'description' => $validated['description'],
            'thumbnail' => $thumbnailPath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan berhasil dikirim! Menunggu ACC Admin di Portal Admin (/admin).');
    }

    /**
     * Approve (ACC) a submitted event or volunteer recruitment.
     */
    public function approve(EventSubmission $submission): RedirectResponse
    {
        $submission->update([
            'status' => 'approved',
        ]);

        return back()->with('success', "Pengajuan \"{$submission->title}\" telah di-ACC dan sekarang tampil live di website!");
    }

    /**
     * Reject a submitted event or volunteer recruitment.
     */
    public function reject(Request $request, EventSubmission $submission): RedirectResponse
    {
        $submission->update([
            'status' => 'rejected',
            'admin_note' => (string) $request->input('admin_note', 'Belum memenuhi kriteria publikasi BePart.'),
        ]);

        return back()->with('success', "Pengajuan \"{$submission->title}\" telah ditolak.");
    }

    /**
     * Update an existing submission's details from the Admin Portal.
     */
    public function update(Request $request, EventSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:event,volunteer'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'organizer' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'string', 'max:100'],
            'event_time' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:pending,approved,rejected'],
            'thumbnail_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,svg,avif', 'max:10240'],
            'thumbnail_url' => ['nullable', 'string', 'max:1000'],
        ]);

        $thumbnailPath = $this->handleThumbnailUpload($request);
        if ($thumbnailPath !== null) {
            $validated['thumbnail'] = $thumbnailPath;
        }

        unset($validated['thumbnail_file'], $validated['thumbnail_url']);

        $submission->update($validated);

        return back()->with('success', "Data \"{$submission->title}\" berhasil diperbarui!");
    }

    /**
     * Save an uploaded thumbnail file or external URL.
     */
    private function handleThumbnailUpload(Request $request): ?string
    {
        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $dir = public_path('uploads/thumbnails');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = Str::random(16).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);

            return 'uploads/thumbnails/'.$filename;
        }

        $url = trim((string) $request->input('thumbnail_url', ''));
        if ($url !== '') {
            return $url;
        }

        return null;
    }

    /**
     * Delete a submission from the Admin Portal.
     */
    public function destroy(EventSubmission $submission): RedirectResponse
    {
        $title = $submission->title;
        $submission->delete();

        return back()->with('success', "Pengajuan \"{$title}\" telah dihapus.");
    }
}
