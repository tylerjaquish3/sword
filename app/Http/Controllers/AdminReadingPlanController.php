<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingPlan;
use App\Services\ReadingPlanParser;
use Illuminate\Http\Request;

class AdminReadingPlanController extends Controller
{
    public function index()
    {
        $plans = ReadingPlan::withCount(['userPlans as active_users_count' => function ($q) {
            $q->whereNull('completed_at')->whereNull('abandoned_at');
        }])->orderBy('name')->get();

        return view('admin.reading-plans', compact('plans'));
    }

    public function preview(Request $request, ReadingPlanParser $parser)
    {
        $request->validate(['plan_text' => 'required|string']);

        return response()->json($this->summarize($parser->parse($request->plan_text)));
    }

    public function store(Request $request, ReadingPlanParser $parser)
    {
        $request->validate(['plan_text' => 'required|string']);

        $parsed = $parser->parse($request->plan_text);
        if (! empty($parsed['errors'])) {
            return back()->withInput()->withErrors(['plan_text' => implode("\n", $parsed['errors'])]);
        }

        ReadingPlan::createFromParsed($parsed);

        return redirect()->route('admin.reading-plans')->with('success', "Reading plan \"{$parsed['name']}\" created.");
    }

    public function destroy(ReadingPlan $readingPlan)
    {
        $active = $readingPlan->userPlans()->whereNull('completed_at')->whereNull('abandoned_at')->count();
        if ($active > 0) {
            return back()->with('error', "Can't delete \"{$readingPlan->name}\": {$active} user(s) are actively reading it.");
        }

        $readingPlan->delete();

        return redirect()->route('admin.reading-plans')->with('success', 'Reading plan deleted.');
    }

    private function summarize(array $parsed): array
    {
        $chapters = collect($parsed['days'])->sum(fn ($d) => count($d['chapters']));
        $bookIds = collect($parsed['days'])->flatMap(fn ($d) => array_column($d['chapters'], 'book_id'))->unique();
        $books = Book::whereIn('id', $bookIds)->pluck('name');

        return [
            'name' => $parsed['name'],
            'description' => $parsed['description'],
            'days' => count($parsed['days']),
            'chapters' => $chapters,
            'books' => $books,
            'errors' => $parsed['errors'],
        ];
    }
}
