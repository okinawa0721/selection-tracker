<?php

namespace App\Repositories\Eloquent;

use App\Models\Company;
use App\Repositories\Contracts\CompanyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentCompanyRepository implements CompanyRepositoryInterface
{
    public function allOrderedByName(): Collection
    {
        return Company::query()
        ->orderBy('name')
        ->get();
    }

    public function findById(int $id): ?Company
    {
        return Company::query()->find($id);
    }

    public function create(array $attributes): Company
    {
        return Company::query()->create($attributes);
    }
}