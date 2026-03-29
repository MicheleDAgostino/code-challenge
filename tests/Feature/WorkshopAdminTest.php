<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workshop;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopAdminTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeEmployee(): User
    {
        return User::factory()->create(['role' => 'employee']);
    }

    private function validWorkshopData(array $override = []): array
    {
        return array_merge([
            'title'        => 'Test Workshop',
            'description'  => 'Una descrizione di test sufficiente.',
            'scheduled_at' => Carbon::tomorrow()->addHour()->format('Y-m-d\TH:i'),
            'ends_at'      => Carbon::tomorrow()->addHours(3)->format('Y-m-d\TH:i'),
            'capacity'     => 10,
        ], $override);
    }

    // ─── ACCESS CONTROL ───────────────────────────────────────

    public function test_employee_cannot_access_admin_workshop_index(): void
    {
        $employee = $this->makeEmployee();

        $response = $this->actingAs($employee)->get(route('admin.workshops.index'));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $response = $this->get(route('admin.workshops.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_workshop_index(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->get(route('admin.workshops.index'));

        $response->assertStatus(200);
    }

    // ─── CREATE ───────────────────────────────────────────────

    public function test_admin_can_create_workshop(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)
            ->post(route('admin.workshops.store'), $this->validWorkshopData());

        $response->assertRedirect(route('admin.workshops.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('workshops', ['title' => 'Test Workshop']);
    }

    public function test_admin_cannot_create_workshop_with_invalid_data(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)
            ->post(route('admin.workshops.store'), [
                'title'       => '',  // richiesto
                'capacity'    => -1,  // minimo 1
                'scheduled_at' => 'not-a-date',
            ]);

        $response->assertSessionHasErrors(['title', 'capacity', 'scheduled_at']);
    }

    public function test_admin_cannot_create_workshop_where_ends_at_before_scheduled_at(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)
            ->post(route('admin.workshops.store'), $this->validWorkshopData([
                'scheduled_at' => Carbon::tomorrow()->addHours(3)->format('Y-m-d\TH:i'),
                'ends_at'      => Carbon::tomorrow()->addHour()->format('Y-m-d\TH:i'), // prima dell'inizio
            ]));

        $response->assertSessionHasErrors(['ends_at']);
    }

    // ─── UPDATE ───────────────────────────────────────────────

    public function test_admin_can_update_workshop(): void
    {
        $admin = $this->makeAdmin();
        $workshop = Workshop::factory()->create();

        $response = $this->actingAs($admin)
            ->put(route('admin.workshops.update', $workshop), $this->validWorkshopData([
                'title' => 'Titolo Aggiornato',
            ]));

        $response->assertRedirect(route('admin.workshops.index'));
        $this->assertDatabaseHas('workshops', ['id' => $workshop->id, 'title' => 'Titolo Aggiornato']);
    }

    // ─── DELETE ───────────────────────────────────────────────

    public function test_admin_can_delete_workshop(): void
    {
        $admin = $this->makeAdmin();
        $workshop = Workshop::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.workshops.destroy', $workshop));

        $response->assertRedirect(route('admin.workshops.index'));
        $this->assertDatabaseMissing('workshops', ['id' => $workshop->id]);
    }

    public function test_deleting_workshop_removes_all_enrollments(): void
    {
        $admin = $this->makeAdmin();
        $employee = $this->makeEmployee();
        $workshop = Workshop::factory()->create();
        $workshop->users()->attach($employee->id, ['status' => 'enrolled']);

        $this->actingAs($admin)
            ->delete(route('admin.workshops.destroy', $workshop));

        $this->assertDatabaseMissing('workshop_user', ['workshop_id' => $workshop->id]);
    }

    // ─── STATS DASHBOARD ──────────────────────────────────────

    public function test_admin_can_access_stats_dashboard(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
    }

    public function test_employee_cannot_access_stats_dashboard(): void
    {
        $employee = $this->makeEmployee();

        $response = $this->actingAs($employee)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }
}
