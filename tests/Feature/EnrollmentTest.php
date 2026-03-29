<?php

namespace Tests\Feature;

use App\Events\EnrollmentChanged;
use App\Models\User;
use App\Models\Workshop;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Event::fake([EnrollmentChanged::class]);
    }

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeEmployee(): User
    {
        return User::factory()->create(['role' => 'employee']);
    }

    private function makeWorkshop(array $attrs = []): Workshop
    {
        return Workshop::factory()->create(array_merge([
            'scheduled_at' => Carbon::tomorrow()->setHour(10),
            'ends_at'      => Carbon::tomorrow()->setHour(12),
            'capacity'     => 5,
        ], $attrs));
    }

    public function test_employee_can_enroll_in_workshop(): void
    {
        $user = $this->makeEmployee();
        $workshop = $this->makeWorkshop();

        $response = $this->actingAs($user)
            ->post(route('enrollments.store', $workshop));

        $response->assertRedirect();
        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $user->id,
            'status'      => 'enrolled',
        ]);
    }

    public function test_unauthenticated_user_cannot_enroll(): void
    {
        $workshop = $this->makeWorkshop();

        $response = $this->post(route('enrollments.store', $workshop));

        $response->assertRedirect(route('login'));
    }

    public function test_employee_cannot_enroll_twice(): void
    {
        $user = $this->makeEmployee();
        $workshop = $this->makeWorkshop();
        $workshop->users()->attach($user->id, ['status' => 'enrolled']);

        $response = $this->actingAs($user)
            ->post(route('enrollments.store', $workshop));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertCount(1, $workshop->users()->where('user_id', $user->id)->get());
    }

    public function test_employee_is_waitlisted_when_workshop_is_full(): void
    {
        $workshop = $this->makeWorkshop(['capacity' => 1]);

        $existing = $this->makeEmployee();
        $workshop->users()->attach($existing->id, ['status' => 'enrolled']);

        $newUser = $this->makeEmployee();
        $response = $this->actingAs($newUser)
            ->post(route('enrollments.store', $workshop));

        $response->assertRedirect();
        $response->assertSessionHas('success'); // waitlisted è ancora un successo
        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $newUser->id,
            'status'      => 'waitlisted',
        ]);
    }

    public function test_employee_cannot_enroll_in_overlapping_workshop(): void
    {
        $user = $this->makeEmployee();

        $workshopA = $this->makeWorkshop([
            'scheduled_at' => Carbon::tomorrow()->setHour(10),
            'ends_at'      => Carbon::tomorrow()->setHour(12),
        ]);
        $workshopA->users()->attach($user->id, ['status' => 'enrolled']);

        $workshopB = $this->makeWorkshop([
            'scheduled_at' => Carbon::tomorrow()->setHour(11),
            'ends_at'      => Carbon::tomorrow()->setHour(13),
        ]);

        $response = $this->actingAs($user)
            ->post(route('enrollments.store', $workshopB));

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('workshop_user', [
            'workshop_id' => $workshopB->id,
            'user_id'     => $user->id,
        ]);
    }

    public function test_employee_can_cancel_enrollment(): void
    {
        $user = $this->makeEmployee();
        $workshop = $this->makeWorkshop();
        $workshop->users()->attach($user->id, ['status' => 'enrolled']);

        $response = $this->actingAs($user)
            ->delete(route('enrollments.destroy', $workshop));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $user->id,
        ]);
    }

    public function test_waitlisted_user_is_promoted_on_cancellation(): void
    {
        $workshop = $this->makeWorkshop(['capacity' => 1]);

        $enrolled = $this->makeEmployee();
        $waitlisted = $this->makeEmployee();

        $workshop->users()->attach($enrolled->id, ['status' => 'enrolled']);
        $workshop->users()->attach($waitlisted->id, ['status' => 'waitlisted']);

        $this->actingAs($enrolled)
            ->delete(route('enrollments.destroy', $workshop));

        $this->assertDatabaseHas('workshop_user', [
            'workshop_id' => $workshop->id,
            'user_id'     => $waitlisted->id,
            'status'      => 'enrolled',
        ]);
        Event::assertDispatched(EnrollmentChanged::class);
    }
}
