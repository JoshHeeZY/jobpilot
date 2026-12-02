<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Observers\ApplicationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(ApplicationObserver::class)] // records timeline events automatically
class Application extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'company',
        'role',
        'location',
        'url',
        'salary',
        'status',
        'position',
        'applied_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'applied_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Timeline of what happened to this application, newest first. */
    public function events(): HasMany
    {
        return $this->hasMany(ApplicationEvent::class)->latest()->latest('id');
    }
}
