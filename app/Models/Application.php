<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;
    protected $fillable = [
        'company_id',
        'position_title',
        'channel',
        'status',
        'applied_at'
    ];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'applied_at' => 'date',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
    public function statusLogs(): HasMany
    {
        return $this->hasMany(ApplicationStatusLog::class)->orderByDesc('changed_at');
    }
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class)->orderBy('round');
    }
}
