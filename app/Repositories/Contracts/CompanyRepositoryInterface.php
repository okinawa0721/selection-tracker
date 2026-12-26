<?php

namespace App\Repositories\Contracts;

use App\Models\Company;
use Illuminate\Database\Eloquent\Collection;

interface CompanyRepositoryInterface
{
    /**
     * @return Collection<int, Company>
     */

    public function allOrderedByName(): Collection;

    public function findById(int $id): ?Company;

    /**
     * @param  array<string, mixed>  $attributes
     */

    public function create(array $attributes): Company;
}