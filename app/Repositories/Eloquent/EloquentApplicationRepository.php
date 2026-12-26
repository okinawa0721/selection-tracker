<?php

namespace App\Repositories\Eloquent;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Repositories\Contracts\ApplicationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EloquentApplicationRepository implements ApplicationRepositoryInterface
{
    public function updateStatus(Application $application, ApplicationStatus $status): Application
    {
        $application->update([
            'status' => $status->value,
        ]);

        return $application->refresh();
    }
    public function paginateWithRelations(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Application::query()
            ->with(['company', 'interviews'])
            ->withCount('statusLogs');

        $status = $filters['status'] ?? null;
        if ($status instanceof ApplicationStatus){
            $query ->where('status',$status->value);
        }

        $companyId = $filters['company_id']?? null;
        if (is_int($companyId) && $companyId > 0){
            $query->where('company_id', $companyId);
        }

        $keyword = isset($filters['keyword'])? trim((string) $filters['keyword']): '';
        if ($keyword !== '') {
            $escaped = addcslashes($keyword, '%_\\');
            $query->where(function (Builder $builder) use ($escaped): void {
                $builder
                ->where('position_title', 'like',"%{$escaped}%")
                ->orWhereHas('company', function (Builder $companyQuery) use ($escaped): void {
                    $companyQuery->where('name','like,' ,"%{$escaped}%");
                });
            });
        }
        
        return $query
        ->orderByDesc('updated_at')
        ->paginate($perPage);
    }

    public function findByIdWithDetails(int $id): ?Application
    {
        return Application::query()
            ->with(['company','statusLogs','interviews'])
            ->find($id);
    }

    public function create(array $attributes): Application
    {
        return Application::query()->create($attributes);
    }

    public function update(application $application, array $attributes): Application
    {
        $application->update($attributes);

        return $application->refresh();
    }
}