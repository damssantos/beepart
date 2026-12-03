<?php

namespace Tests\Feature;

use App\Models\EventSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminThumbnailUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_thumbnail_and_it_appears_on_all_pages(): void
    {
        $submission = EventSubmission::query()->create([
            'type' => 'event',
            'slug' => 'niliving-pottery-workshop',
            'title' => 'NiLiving Pottery Workshop',
            'category' => 'Kreativitas',
            'organizer' => 'NiLiving',
            'event_date' => 'Sabtu, 31 Okt 2026',
            'event_time' => '11.00 - 13.00 WIB',
            'location' => '174MU Mbloc, Jakarta Selatan',
            'price' => 'Rp 195.000',
            'contact' => '+62 812-8722-3079',
            'description' => 'Workshop kreatif bersama NiLiving.',
            'status' => 'approved',
        ]);

        $file = UploadedFile::fake()->image('new-poster.png', 600, 400);

        $response = $this->post("/admin/submissions/{$submission->id}/update", [
            'type' => $submission->type,
            'title' => $submission->title,
            'category' => $submission->category,
            'organizer' => $submission->organizer,
            'event_date' => $submission->event_date,
            'event_time' => $submission->event_time,
            'location' => $submission->location,
            'price' => $submission->price,
            'contact' => $submission->contact,
            'description' => $submission->description,
            'status' => $submission->status,
            'thumbnail_file' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $submission->refresh();
        $this->assertNotNull($submission->thumbnail);
        $this->assertFileExists(public_path($submission->thumbnail));

        $this->get('/admin')->assertOk()->assertSee($submission->thumbnail);
        $this->get('/cari-kegiatan')->assertOk()->assertSee($submission->thumbnail);
        $this->get('/cari-kegiatan/niliving-pottery-workshop')->assertOk()->assertSee($submission->thumbnail);
        $this->get('/')->assertOk()->assertSee($submission->thumbnail);

        @unlink(public_path($submission->thumbnail));
    }

    public function test_submit_event_with_thumbnail_goes_to_admin_pending_and_appears_after_acc(): void
    {
        $file = UploadedFile::fake()->image('submitted-poster.png', 600, 400);

        $submitResponse = $this->post('/submit-event', [
            'type' => 'event',
            'title' => 'Lari Pagi Nusantara',
            'category' => 'Olahraga',
            'organizer' => 'Komunitas Lari ID',
            'event_date' => '2026-12-20',
            'location' => 'Senayan, Jakarta',
            'price' => 'Gratis',
            'contact' => '08123456789',
            'description' => 'Acara lari pagi bersama komunitas.',
            'thumbnail_file' => $file,
        ]);

        $submitResponse->assertRedirect();
        $submitResponse->assertSessionHas('success');

        $submission = EventSubmission::query()->where('title', 'Lari Pagi Nusantara')->firstOrFail();
        $this->assertSame('pending', $submission->status);
        $this->assertSame('Olahraga', $submission->category);
        $this->assertNotNull($submission->thumbnail);

        // Before ACC: appears in admin pending, not on /cari-kegiatan
        $this->get('/admin?status=pending')->assertOk()->assertSee('Lari Pagi Nusantara');
        $this->get('/cari-kegiatan')->assertOk()->assertDontSee('Lari Pagi Nusantara');

        // Admin ACC
        $this->post("/admin/submissions/{$submission->id}/approve")->assertRedirect();
        $submission->refresh();
        $this->assertSame('approved', $submission->status);

        // After ACC: appears on /cari-kegiatan with category data-category="olahraga" and thumbnail
        $this->get('/cari-kegiatan')
            ->assertOk()
            ->assertSee('Lari Pagi Nusantara')
            ->assertSee('data-category="olahraga"', false)
            ->assertSee($submission->thumbnail);

        @unlink(public_path($submission->thumbnail));
    }
}
