<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Services\Contracts\ApplicationStatusServiceInterface;
use DomainException;
use Illuminate\Http\JsonResponse;

class ApplicationStatusController extends Controller
{
    public function __construct(
        private readonly ApplicationStatusServiceInterface $statusService,
    ) {}

    public function update(
        UpdateApplicationStatusRequest $request,
        Application $application,
    ): JsonResponse {
        $validated = $request->validated();
        $nextStatus = ApplicationStatus::from($validated['status']);
        $note = $validated['note'] ?? null;

        try {
            $updated = $this->statusService->changeStatus($application, $nextStatus, $note);
        } catch (DomainException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'data' => [
                'id' => $updated->id,
                'status' => $updated->status instanceof ApplicationStatus
                    ? $updated->status->value
                    : $updated->status,
            ],
        ]);
    }
}