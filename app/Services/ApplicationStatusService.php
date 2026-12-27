<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ApplicationStatusLog;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use App\Services\Contracts\ApplicationStatusServiceInterface;
use DomainException;
use Illuminate\Support\Facades\DB;

class ApplicationStatusService implements ApplicationStatusServiceInterface
{
    public function __construct(
        private readonly ApplicationRepositoryInterface $applications,
    ){}

    public function changeStatus(
        Application $application,
        ApplicationStatus $nextStatus,
        ?string $note = null,
    ): Application {
        $currentStatus = $application->status instanceof ApplicationStatus
            ? $application->status
            : ApplicationStatus::from((string) $application->status);

            if ($currentStatus === $nextStatus) {
                return $application;
            }

            if (! $currentStatus->canTransitionTo($nextStatus)) {
                throw new DomainException(
                    sprintf(
                        'ステータスを　%s から %s へ変更できません。',
                        $currentStatus->value,
                        $nextStatus->value,
                    )
                );
            }

            return DB::transaction(function () use ($application, $currentStatus,$nextStatus, $note): Application{
                $updated = $this->applications->updateStatus($application, $nextStatus);

                ApplicationStatusLog::create([
                    'application_id' => $updated->id,
                    'from_status' => $currentStatus->value,
                    'to_status' => $nextStatus->value,
                    'note' => $note,
                ]);

                return $updated;
            });
    }
}