<?php


namespace App\Repositories\Contracts;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ApplicationRepositoryInterface
{
    /**
     * @param  array{status?: ?ApplicationStatus, company_id?: ?int, keyword?: ?string}  $filters
     */
    public function paginateWithRelations(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findByIdWithDetails(int $id): ?Application;

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Application;

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function updateStatus(Application $application, ApplicationStatus $status): Application;
}