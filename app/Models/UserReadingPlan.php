<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserReadingPlan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'completed_at' => 'datetime',
        'abandoned_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('user', function (Builder $builder) {
            $builder->where('user_reading_plans.user_id', auth()->id());
        });

        static::creating(function (self $model) {
            $model->user_id ??= auth()->id();
        });
    }

    public function plan()
    {
        return $this->belongsTo(ReadingPlan::class, 'reading_plan_id');
    }

    public function scopeActive($query)
    {
        return $query->whereNull('completed_at')->whereNull('abandoned_at');
    }

    public function projectedEnd(): Carbon
    {
        return $this->start_date->copy()->addDays(max($this->plan->total_days - 1, 0));
    }

    /**
     * Plan chapters flagged done: the user has read that book/chapter (any
     * translation) on or after the plan's start date.
     *
     * @return Collection<int, object{id:int,day_number:int,book_id:int,chapter_number:int,done:bool}>
     */
    public function chapterStatus()
    {
        $reads = DB::table('user_reads')
            ->where('user_id', $this->user_id)
            ->where('read_at', '>=', $this->start_date->copy()->startOfDay())
            ->get(['book_id', 'chapter_number'])
            ->map(fn ($r) => $r->book_id.':'.$r->chapter_number)
            ->flip();

        return $this->plan->chapters()->get()->map(function ($c) use ($reads) {
            $c->done = $reads->has($c->book_id.':'.$c->chapter_number);

            return $c;
        });
    }

    /**
     * @return array{done:int,total:int,percent:int,next:?ReadingPlanChapter,next_day:?int,today:int,total_days:int,days_behind:int,projected_end:Carbon}
     */
    public function progress(): array
    {
        $chapters = $this->chapterStatus();
        $total = $chapters->count();
        $done = $chapters->where('done', true)->count();
        $next = $chapters->firstWhere('done', false);
        $totalDays = $this->plan->total_days;
        $today = min(max($this->start_date->diffInDays(now()->startOfDay(), false) + 1, 1), max($totalDays, 1));

        // Days whose chapters are all read, counted contiguously from day 1
        $completedDays = $chapters->groupBy('day_number')->filter(fn ($d) => $d->every('done'))->count();

        return [
            'done' => $done,
            'total' => $total,
            'percent' => $total ? (int) floor($done / $total * 100) : 0,
            'next' => $next,
            'next_day' => $next?->day_number,
            'today' => $today,
            'total_days' => $totalDays,
            'days_behind' => max(($today - 1) - $completedDays, 0),
            'projected_end' => $this->projectedEnd(),
        ];
    }

    /**
     * Mark the plan completed once every chapter has been read.
     */
    public function syncCompletion(): void
    {
        if ($this->completed_at || $this->abandoned_at) {
            return;
        }

        $status = $this->chapterStatus();
        if ($status->isNotEmpty() && $status->every('done')) {
            $this->update(['completed_at' => now()]);
        }
    }

    /**
     * The signed-in user's active plan (with plan loaded), after marking it
     * completed if every chapter has been read. Null when there is none.
     */
    public static function current(): ?self
    {
        $active = static::active()->with('plan')->latest('id')->first();
        $active?->syncCompletion();

        return $active && ! $active->completed_at ? $active : null;
    }
}
