<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookStudy;
use App\Models\Chapter;
use App\Models\ProverbsGroup;
use App\Models\ProverbsVerseGroup;
use App\Models\Topic;
use App\Models\TopicExcludedReference;
use App\Models\TopicNote;
use App\Models\Translation;
use App\Models\ReadingPlan;
use App\Models\UserRead;
use App\Models\UserReadingPlan;
use App\Models\Verse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $topics = Topic::where('user_id', Auth::id())->get();

        $activeStudies = BookStudy::where('user_id', Auth::id())
            ->active()->with(['book' => fn($q) => $q->withCount('chapters')])->latest()->get();
        $completedStudies = BookStudy::where('user_id', Auth::id())
            ->completed()->with(['book' => fn($q) => $q->withCount('chapters')])->latest('completed_at')->get();
        $allBooks = Book::withCount('chapters')->orderBy('sort_order')->get();

        $studyBookIds = $activeStudies->pluck('book_id')
            ->concat($completedStudies->pluck('book_id'))->unique();
        $chaptersReadByBook = UserRead::where('user_id', Auth::id())
            ->whereIn('book_id', $studyBookIds)
            ->selectRaw('book_id, COUNT(DISTINCT chapter_number) as read_count')
            ->groupBy('book_id')
            ->pluck('read_count', 'book_id');

        $proverbsGroups = collect();
        $proverbsUnassignedCount = 0;

        if (Auth::user()->is_admin) {
            $proverbsGroups = ProverbsGroup::where('user_id', Auth::id())
                ->withCount('verseAssignments')
                ->orderBy('created_at')
                ->get();

            $proverbsBook = Book::where('name', 'Proverbs')->first();
            if ($proverbsBook) {
                $translationId = Auth::user()->default_translation_id ?? Translation::first()?->id;
                $proverbsChapterIds = Chapter::where('book_id', $proverbsBook->id)->pluck('id');
                $totalProverbsVerses = Verse::where('translation_id', $translationId)
                    ->whereIn('chapter_id', $proverbsChapterIds)
                    ->count();
                $assignedProverbsVerses = ProverbsVerseGroup::where('user_id', Auth::id())
                    ->whereIn('chapter_id', $proverbsChapterIds)
                    ->count();
                $proverbsUnassignedCount = max(0, $totalProverbsVerses - $assignedProverbsVerses);
            }
        }

        $readingPlans = ReadingPlan::withCount('chapters')->orderBy('name')->get()->each(function ($plan) {
            $plan->days = $plan->total_days;
            $plan->books = $plan->booksCovered();
        });
        $activeUserPlan = UserReadingPlan::current();
        $activePlanProgress = $activeUserPlan?->progress();

        return view('topics.index', compact('topics', 'activeStudies', 'completedStudies', 'allBooks', 'chaptersReadByBook', 'proverbsGroups', 'proverbsUnassignedCount', 'readingPlans', 'activeUserPlan', 'activePlanProgress'));
    }

    public function create()
    {
        return redirect()->route('topics.index');
    }

    /**
     * Store a newly created topic.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
        ]);

        Topic::create([
            'user_id'     => Auth::id(),
            'name'        => $request->name,
            'description' => $request->description,
            'keywords'    => $request->keywords,
        ]);

        if ($request->ajax()) {
            return response()->json(['redirect' => route('topics.index')]);
        }

        return redirect()->route('topics.index')->with('success', 'Topic created successfully.');
    }

    /**
     * Show the form for editing the specified topic.
     */
    public function edit(Topic $topic)
    {
        $matchingVerses = collect();
        
        if ($topic->keywords) {
            $keywords = array_map('trim', explode(',', $topic->keywords));
            
            foreach ($keywords as $keyword) {
                if (empty($keyword)) continue;

                $verses = Verse::with(['chapter.book', 'translation'])
                    ->where('text', 'LIKE', '%' . $keyword . '%')
                    ->limit(500)
                    ->get()
                    ->map(function ($verse) use ($keyword) {
                        $verse->matched_keyword = $keyword;
                        return $verse;
                    });

                $matchingVerses = $matchingVerses->concat($verses);
            }

            // Remove duplicates based on verse id, keeping first match
            $matchingVerses = $matchingVerses->unique('id');

            // Drop references the user marked as not relevant to this topic
            $excluded = $topic->excludedReferences()->pluck('reference')->all();
            if ($excluded) {
                $matchingVerses = $matchingVerses->reject(fn($v) => in_array($v->reference, $excluded, true));
            }
        }
        
        $notes = $topic->notes()->with('verses.chapter.book')->get();

        return view('topics.edit', compact('topic', 'matchingVerses', 'notes'));
    }

    /**
     * Update the specified topic.
     */
    public function update(Request $request, Topic $topic)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
        ]);

        $topic->update([
            'name' => $request->name,
            'description' => $request->description,
            'keywords' => $request->keywords,
        ]);

        return redirect()->route('topics.edit', $topic)->with('success', 'Topic updated successfully.');
    }

    public function complete(Topic $topic)
    {
        abort_unless($topic->user_id === Auth::id(), 403);
        $topic->update(['completed_at' => now()]);

        return response()->json(['completed_at' => $topic->completed_at->format('M j, Y')]);
    }

    public function uncomplete(Topic $topic)
    {
        abort_unless($topic->user_id === Auth::id(), 403);
        $topic->update(['completed_at' => null]);

        return response()->json(['completed_at' => null]);
    }

    public function storeNote(Request $request, Topic $topic)
    {
        $request->validate(['note' => 'required|string']);

        $note = $topic->notes()->create(['user_id' => Auth::id(), 'note' => $request->note]);

        if ($request->filled('verse_ids')) {
            $note->verses()->attach(
                array_filter(array_map('intval', explode(',', $request->verse_ids)))
            );
        }

        $note->load('verses.chapter.book');

        return response()->json([
            'id'         => $note->id,
            'note'       => $note->note,
            'created_at' => $note->created_at->format('M j, Y g:i A'),
            'verses'     => $note->verseGroups(),
        ]);
    }

    public function excludeReference(Request $request, Topic $topic)
    {
        abort_unless($topic->user_id === Auth::id(), 403);
        $data = $request->validate(['reference' => 'required|string|max:255']);

        $topic->excludedReferences()->firstOrCreate(['reference' => $data['reference']]);

        return response()->json(['ok' => true]);
    }

    public function restoreReference(Request $request, Topic $topic)
    {
        abort_unless($topic->user_id === Auth::id(), 403);
        $data = $request->validate(['reference' => 'required|string|max:255']);

        $topic->excludedReferences()->where('reference', $data['reference'])->delete();

        return response()->json(['ok' => true]);
    }

    public function destroyNote(TopicNote $note)
    {
        $note->delete();
        return response()->json(['ok' => true]);
    }

    public function verseSearch(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $q = preg_replace('/\s+/', ' ', $q);

        // References match from the start ("john" must not pull in "1 John"), and an
        // exact reference ("John 1:1", every translation) sorts ahead of longer ones
        // that merely start with it ("John 1:10"). Text matches come last.
        $verses = Verse::with(['chapter.book', 'translation'])
            ->where(function ($query) use ($q) {
                $query->where('reference', 'LIKE', $q . '%')
                      ->orWhere('text', 'LIKE', '%' . $q . '%');
            })
            ->orderByRaw(
                'CASE WHEN LOWER(reference) = ? THEN 0 WHEN reference LIKE ? THEN 1 ELSE 2 END',
                [mb_strtolower($q), $q . '%']
            )
            ->orderBy('chapter_id')
            ->orderBy('number')
            ->orderBy('translation_id')
            ->limit(30)
            ->get()
            ->map(fn($v) => [
                'id'          => $v->id,
                'reference'   => $v->reference,
                'translation' => $v->translation->name ?? '',
                'text'        => $v->text,
                'url'         => route('translations.index') . '?translation=' . $v->translation_id
                               . '&book=' . $v->chapter->book->id
                               . '&chapter=' . $v->chapter->number,
            ]);

        return response()->json($verses);
    }

    /**
     * Remove the specified topic.
     */
    public function destroy(Topic $topic)
    {
        $topic->delete();

        return redirect()->route('topics.index')->with('success', 'Topic deleted successfully.');
    }
}