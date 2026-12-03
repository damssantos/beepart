<?php

use App\Http\Controllers\AdminPortalController;
use App\Models\EventSubmission;
use App\Services\EventCatalog;
use App\Services\ExperienceCatalog;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $popularEvents = array_slice(EventCatalog::forListing(), 0, 4);
    $openCommittees = array_slice(ExperienceCatalog::forListing(), 0, 3);
    $featuredEvent = EventCatalog::findBySlug('sherlock-holmes-allegro-molto') ?? ($popularEvents[0] ?? null);

    return view('dashboard', [
        'popularEvents' => $popularEvents,
        'openCommittees' => $openCommittees,
        'featuredEvent' => $featuredEvent,
    ]);
});

Route::get('/dashboard', function () {
    $popularEvents = array_slice(EventCatalog::forListing(), 0, 4);
    $openCommittees = array_slice(ExperienceCatalog::forListing(), 0, 3);
    $featuredEvent = EventCatalog::findBySlug('sherlock-holmes-allegro-molto') ?? ($popularEvents[0] ?? null);

    return view('dashboard', [
        'popularEvents' => $popularEvents,
        'openCommittees' => $openCommittees,
        'featuredEvent' => $featuredEvent,
    ]);
})->name('dashboard');

Route::get('/cari-kegiatan', function () {
    return view('kegiatan', [
        'events' => EventCatalog::forListing(),
    ]);
})->name('kegiatan');

Route::get('/cari-kegiatan/{slug}', function (string $slug) {
    $event = EventCatalog::findBySlug($slug);

    if ($event === null) {
        abort(404);
    }

    $relatedEvents = EventCatalog::related($slug, 4);

    return view('kegiatan-detail', [
        'event' => $event,
        'relatedEvents' => $relatedEvents,
    ]);
})->name('kegiatan.detail');

Route::get('/cari-pengalaman', function () {
    $approvedExperiences = EventSubmission::query()
        ->where('type', 'volunteer')
        ->where('status', 'approved')
        ->whereNotIn('slug', array_keys(ExperienceCatalog::all()))
        ->latest()
        ->get();

    return view('pengalaman', [
        'approvedExperiences' => $approvedExperiences,
    ]);
})->name('pengalaman');

Route::get('/cari-pengalaman/{slug}', function (string $slug) {
    $experience = ExperienceCatalog::findBySlug($slug);

    if ($experience === null) {
        abort(404);
    }

    $relatedExperiences = ExperienceCatalog::related($slug, 4);

    return view('pengalaman-detail', [
        'experience' => $experience,
        'relatedExperiences' => $relatedExperiences,
    ]);
})->name('pengalaman.detail');

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang');

// Submit Event / Lowongan Public Endpoint
Route::post('/submit-event', [AdminPortalController::class, 'storeSubmission'])->name('submissions.store');

// Admin Portal Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminPortalController::class, 'index'])->name('dashboard');
    Route::post('/submissions/{submission}/approve', [AdminPortalController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{submission}/reject', [AdminPortalController::class, 'reject'])->name('submissions.reject');
    Route::post('/submissions/{submission}/update', [AdminPortalController::class, 'update'])->name('submissions.update.post');
    Route::put('/submissions/{submission}', [AdminPortalController::class, 'update'])->name('submissions.update');
    Route::delete('/submissions/{submission}', [AdminPortalController::class, 'destroy'])->name('submissions.destroy');
});
