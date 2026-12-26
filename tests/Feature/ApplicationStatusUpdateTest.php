<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationStatusUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_status_transition_updates_application_and_writes_audit_log(): void
    {
        $application = Application::factory()->create([
            'status' => ApplicationStatus::Applied->value,
        ]);

        $response = $this->patchJson("/applications/{$application->id}/status", [
            'status' => ApplicationStatus::Screening->value,
            'note' => '書類通過の連絡あり',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.id', $application->id)
            ->assertJsonPath('data.status', ApplicationStatus::Screening->value);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Screening->value,
        ]);

        $this->assertDatabaseHas('application_status_logs', [
            'application_id' => $application->id,
            'from_status' => ApplicationStatus::Applied->value,
            'to_status' => ApplicationStatus::Screening->value,
            'note' => '書類通過の連絡あり',
        ]);
    }

    public function test_invalid_status_transition_returns_422_and_does_not_write_audit_log(): void
    {
        $application = Application::factory()->create([
            'status' => ApplicationStatus::Applied->value,
        ]);

        $response = $this->patchJson("/applications/{$application->id}/status", [
            'status' => ApplicationStatus::Offer->value,
        ]);

        $response->assertStatus(422);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => ApplicationStatus::Applied->value,
        ]);

        $this->assertDatabaseCount('application_status_logs', 0);
    }

    public function test_invalid_enum_value_fails_validation_with_422(): void
    {
        $application = Application::factory()->create([
            'status' => ApplicationStatus::Applied->value,
        ]);

        $response = $this->patchJson("/applications/{$application->id}/status", [
            'status' => 'unknown_status',
        ]);

        $response->assertUnprocessable();
    }
}