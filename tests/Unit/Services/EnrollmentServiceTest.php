<?php

namespace Tests\Unit\Services;

use App\Events\EnrollmentChanged;
use App\Models\User;
use App\Models\Workshop;
use App\Services\EnrollmentService;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EnrollmentServiceTest extends TestCase
{
    use RefreshDatabase;

    private EnrollmentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new EnrollmentService();

        // Impedisce ai test di sparare eventi WebSocket reali
        Event::fake([EnrollmentChanged::class]);
    }

    private function makeWorkshop(array $attrs = []): Workshop
    {
        return Workshop::factory()->create(array_merge([
            'scheduled_at' => Carbon::tomorrow()->setHour(10),
            'ends_at'      => Carbon::tomorrow()->setHour(12),
            'capacity'     => 5,
        ], $attrs));
    }

    // ─── ENROLL ───────────────────────────────────────────────

    public function test_enroll_user_successfully(): void
    {
        $user = User::factory()->create();
        $workshop = $this->makeWorkshop();

        $this->service->enrollUser($workshop, $user);

        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $user->id,
            'status'      => 'enrolled',
        ]);
        Event::assertDispatched(EnrollmentChanged::class);
    }

    public function test_enroll_fails_when_user_already_enrolled(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Sei già registrato');

        $user = User::factory()->create();
        $workshop = $this->makeWorkshop();
        $workshop->users()->attach($user->id, ['status' => 'enrolled']);

        $this->service->enrollUser($workshop, $user);
    }

    public function test_enroll_creates_waitlist_entry_when_workshop_is_full(): void
    {
        $workshop = $this->makeWorkshop(['capacity' => 1]);

        // Riempi il workshop
        $existingUser = User::factory()->create();
        $workshop->users()->attach($existingUser->id, ['status' => 'enrolled']);

        // Tenta una seconda iscrizione
        $newUser = User::factory()->create();
        $this->service->enrollUser($workshop, $newUser);

        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $newUser->id,
            'status'      => 'waitlisted',
        ]);
    }

    public function test_enroll_fails_when_schedules_overlap(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('si sovrappone temporalmente');

        $user = User::factory()->create();

        // Workshop A: 10:00 - 12:00
        $workshopA = $this->makeWorkshop([
            'scheduled_at' => Carbon::tomorrow()->setHour(10),
            'ends_at'      => Carbon::tomorrow()->setHour(12),
        ]);
        $workshopA->users()->attach($user->id, ['status' => 'enrolled']);

        // Workshop B: 11:00 - 13:00 (si sovrappone ad A)
        $workshopB = $this->makeWorkshop([
            'scheduled_at' => Carbon::tomorrow()->setHour(11),
            'ends_at'      => Carbon::tomorrow()->setHour(13),
        ]);

        $this->service->enrollUser($workshopB, $user);
    }

    public function test_enroll_allows_non_overlapping_workshops(): void
    {
        $user = User::factory()->create();

        // Workshop A: 10:00 - 12:00
        $workshopA = $this->makeWorkshop([
            'scheduled_at' => Carbon::tomorrow()->setHour(10),
            'ends_at'      => Carbon::tomorrow()->setHour(12),
        ]);
        $workshopA->users()->attach($user->id, ['status' => 'enrolled']);

        // Workshop B: 12:00 - 14:00 (non si sovrappone)
        $workshopB = $this->makeWorkshop([
            'scheduled_at' => Carbon::tomorrow()->setHour(12),
            'ends_at'      => Carbon::tomorrow()->setHour(14),
        ]);

        $this->service->enrollUser($workshopB, $user);

        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshopB->id,
            'user_id'     => $user->id,
            'status'      => 'enrolled',
        ]);
    }

    // ─── UNENROLL ─────────────────────────────────────────────

    public function test_unenroll_removes_user_from_workshop(): void
    {
        $user = User::factory()->create();
        $workshop = $this->makeWorkshop();
        $workshop->users()->attach($user->id, ['status' => 'enrolled']);

        $this->service->unenrollUser($workshop, $user);

        $this->assertDatabaseMissing('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $user->id,
        ]);
        Event::assertDispatched(EnrollmentChanged::class);
    }

    public function test_unenroll_promotes_first_waitlisted_user(): void
    {
        $workshop = $this->makeWorkshop(['capacity' => 1]);

        $enrolled = User::factory()->create();
        $waitlisted1 = User::factory()->create();
        $waitlisted2 = User::factory()->create();

        $workshop->users()->attach($enrolled->id, ['status' => 'enrolled']);

        // Metti in coda (simulando timestamp diversi)
        $workshop->users()->attach($waitlisted1->id, ['status' => 'waitlisted']);
        sleep(1); // gap minimo per garantire l'ordine FIFO
        $workshop->users()->attach($waitlisted2->id, ['status' => 'waitlisted']);

        // Cancella l'iscritto ufficiale
        $this->service->unenrollUser($workshop, $enrolled);

        // Il primo in attesa deve diventare enrolled
        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $waitlisted1->id,
            'status'      => 'enrolled',
        ]);
        // Il secondo rimane in attesa
        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $waitlisted2->id,
            'status'      => 'waitlisted',
        ]);
    }

    public function test_unenroll_does_nothing_when_user_not_enrolled(): void
    {
        $user = User::factory()->create();
        $workshop = $this->makeWorkshop();

        // Nessuna eccezione, nessun side-effect
        $this->service->unenrollUser($workshop, $user);

        $this->assertDatabaseMissing('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $user->id,
        ]);
    }
}
