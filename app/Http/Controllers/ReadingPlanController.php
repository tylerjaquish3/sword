<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingPlan;
use App\Models\UserReadingPlan;
use Illuminate\Http\Request;

class ReadingPlanController extends Controller
{
    /**
     * Day-by-day readings for the plan preview modal.
     */
    public function show(ReadingPlan $readingPlan)
    {
        $bookNames = Book::pluck('name', 'id');

        $days = $readingPlan->chapters()->get()->groupBy('day_number')->map(function ($rows, $day) use ($bookNames) {
            // Collapse consecutive chapters of the same book into ranges, keeping reading order
            $runs = [];
            foreach ($rows as $row) {
                $last = count($runs) - 1;
                if ($last >= 0 && $runs[$last]['book_id'] === $row->book_id && $runs[$last]['end'] + 1 === $row->chapter_number) {
                    $runs[$last]['end'] = $row->chapter_number;
                } else {
                    $runs[] = ['book_id' => $row->book_id, 'start' => $row->chapter_number, 'end' => $row->chapter_number];
                }
            }

            $readings = collect($runs)->map(fn ($r) => $bookNames[$r['book_id']].' '.($r['start'] === $r['end'] ? $r['start'] : $r['start'].'-'.$r['end']));

            return ['day' => (int) $day, 'readings' => $readings->implode('; ')];
        })->values();

        return response()->json([
            'name' => $readingPlan->name,
            'description' => $readingPlan->description,
            'days' => $days,
        ]);
    }

    /**
     * The next unread chapter in the user's active plan, relative to the chapter
     * they're viewing (book_id + chapter). Prefers chapters later in the plan than
     * the current one, then falls back to earlier unread chapters.
     */
    public function next(Request $request)
    {
        $plan = UserReadingPlan::current();
        if (! $plan) {
            return response()->json(['next' => null]);
        }

        $chapters = $plan->chapterStatus()->values();
        $bookId = (int) $request->query('book_id');
        $chapter = (int) $request->query('chapter');

        $currentIndex = $chapters->search(fn ($c) => $c->book_id === $bookId && $c->chapter_number === $chapter);
        $unread = $chapters->filter(fn ($c, $i) => ! $c->done && $i !== $currentIndex);

        $next = $currentIndex === false
            ? $unread->first()
            : ($unread->first(fn ($c, $i) => $i > $currentIndex) ?? $unread->first());

        return response()->json([
            'next' => $next ? [
                'book_id' => $next->book_id,
                'chapter' => $next->chapter_number,
                'day' => $next->day_number,
            ] : null,
        ]);
    }

    public function start(ReadingPlan $readingPlan)
    {
        if (UserReadingPlan::active()->exists()) {
            return back()->with('error', 'You already have an active reading plan. Abandon it before starting another.');
        }

        if ($readingPlan->chapters()->doesntExist()) {
            return back()->with('error', 'That reading plan has no readings.');
        }

        UserReadingPlan::create([
            'reading_plan_id' => $readingPlan->id,
            'start_date' => now()->toDateString(),
        ]);

        return redirect()->to(route('topics.index').'#reading-plans')
            ->with('success', "Started \"{$readingPlan->name}\".");
    }

    public function abandon(UserReadingPlan $userReadingPlan)
    {
        $userReadingPlan->update(['abandoned_at' => now()]);

        return redirect()->to(route('topics.index').'#reading-plans')
            ->with('success', 'Reading plan abandoned.');
    }
}
