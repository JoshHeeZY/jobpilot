<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A single entry in an application's timeline.
 * These are created automatically by ApplicationObserver.
 */
class ApplicationEvent extends Model
{
    public const CREATED = 'created';
    public const MOVED = 'moved';

    protected $fillable = ['type', 'from_status', 'to_status', 'created_at'];

    protected function casts(): array
    {
        return [
            'from_status' => ApplicationStatus::class,
            'to_status' => ApplicationStatus::class,
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /** Human-readable sentence for the timeline. */
    public function description(): string
    {
        return match ($this->type) {
            self::CREATED => "Added to {$this->to_status->label()}",
            self::MOVED => "Moved from {$this->from_status->label()} to {$this->to_status->label()}",
            default => 'Updated',
        };
    }
}
