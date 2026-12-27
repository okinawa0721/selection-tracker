<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Enums\ApplicationStatus;
use App\Models\Application;

interface ApplicationStatusServiceInterface
{
    public function changeStatus(
        Application $application,
        ApplicationStatus $nextStatus,
        ?string $note = null,
    ): Application;
}