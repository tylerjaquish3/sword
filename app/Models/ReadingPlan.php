<?php

namespace App\Models;

use App\Services\ReadingPlanParser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReadingPlan extends Model
{
    protected $guarded = [];

    /**
     * Persist a plan from ReadingPlanParser output (assumed to have no errors).
     */
    public static function createFromParsed(array $parsed): self
    {
        return DB::transaction(function () use ($parsed) {
            $plan = static::create([
                'name' => $parsed['name'],
                'description' => $parsed['description'],
            ]);

            $rows = [];
            foreach ($parsed['days'] as $day) {
                foreach ($day['chapters'] as $pos => $c) {
                    $rows[] = [
                        'reading_plan_id' => $plan->id,
                        'day_number' => $day['day'],
                        'position' => $pos + 1,
                        'book_id' => $c['book_id'],
                        'chapter_number' => $c['chapter'],
                    ];
                }
            }
            foreach (array_chunk($rows, 200) as $chunk) {
                $plan->chapters()->insert($chunk);
            }

            return $plan;
        });
    }

    /**
     * Insert every plan file in a directory (default docs/reading-plans/*.txt)
     * whose name doesn't already exist. Safe to run repeatedly.
     *
     * @return array<int,string> names of the plans created
     */
    public static function importFromDirectory(?string $dir = null): array
    {
        $dir ??= base_path('docs/reading-plans');

        // Fresh installs have no Bible data yet, so there is nothing to map plans onto.
        if (! DB::table('books')->exists()) {
            return [];
        }

        $parser = new ReadingPlanParser;
        $created = [];

        foreach (glob($dir.'/*.txt') ?: [] as $file) {
            $parsed = $parser->parse(file_get_contents($file));

            if (! empty($parsed['errors'])) {
                throw new \RuntimeException(basename($file).': '.implode(' ', $parsed['errors']));
            }

            if (static::where('name', $parsed['name'])->exists()) {
                continue;
            }

            static::createFromParsed($parsed);
            $created[] = $parsed['name'];
        }

        return $created;
    }

    public function chapters()
    {
        return $this->hasMany(ReadingPlanChapter::class)->orderBy('day_number')->orderBy('position');
    }

    public function userPlans()
    {
        return $this->hasMany(UserReadingPlan::class)->withoutGlobalScopes();
    }

    public function getTotalDaysAttribute(): int
    {
        return (int) $this->chapters()->max('day_number');
    }

    public function getTotalChaptersAttribute(): int
    {
        return $this->chapters()->count();
    }

    /**
     * Book names covered by the plan, in canonical order.
     *
     * @return Collection<int, string>
     */
    public function booksCovered()
    {
        return Book::whereIn('id', $this->chapters()->select('book_id'))->pluck('name');
    }
}
