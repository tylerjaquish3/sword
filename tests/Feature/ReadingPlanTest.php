<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Chapter;
use App\Models\ReadingPlan;
use App\Models\Translation;
use App\Models\User;
use App\Models\UserReadingPlan;
use App\Services\ReadingPlanParser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReadingPlanTest extends TestCase
{
    use RefreshDatabase;

    private Book $matthew;

    private Book $psalms;

    private Book $firstJohn;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->matthew = $this->makeBook('Matthew', 5, 1);
        $this->psalms = $this->makeBook('Psalms', 3, 2);
        $this->firstJohn = $this->makeBook('1 John', 2, 3);
    }

    private function makeBook(string $name, int $chapters, int $sort): Book
    {
        $book = Book::create(['name' => $name, 'abbr' => substr($name, 0, 3), 'new_testament' => 1, 'sort_order' => $sort]);
        for ($i = 1; $i <= $chapters; $i++) {
            Chapter::create(['book_id' => $book->id, 'number' => $i]);
        }

        return $book;
    }

    private function planText(): string
    {
        return "Name: Test Plan\nDescription: A test\nDay 1: Matthew 1-2; Psalm 1\nDay 2: Matthew 3; 1 John\n";
    }

    private function savePlan(): ReadingPlan
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('admin.reading-plans.store'), ['plan_text' => $this->planText()])->assertRedirect();

        return ReadingPlan::firstOrFail();
    }

    public function test_parser_parses_ranges_aliases_and_whole_books(): void
    {
        $parsed = app(ReadingPlanParser::class)->parse($this->planText());

        $this->assertSame([], $parsed['errors']);
        $this->assertSame('Test Plan', $parsed['name']);
        $this->assertCount(2, $parsed['days']);
        $this->assertCount(3, $parsed['days'][0]['chapters']);
        // Matthew 3 + whole 1 John (2 chapters)
        $this->assertCount(3, $parsed['days'][1]['chapters']);
    }

    public function test_parser_reports_errors(): void
    {
        $parsed = app(ReadingPlanParser::class)->parse("Name: X\nDay 1: Narnia 1\nDay 3: Matthew 9\n");

        $this->assertCount(3, $parsed['errors']);
        $this->assertStringContainsString('unknown book', $parsed['errors'][0]);
        $this->assertStringContainsString('expected Day 2', $parsed['errors'][1]);
        $this->assertStringContainsString('out of range', $parsed['errors'][2]);
    }

    public function test_non_admin_cannot_open_admin_tab(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.reading-plans'))
            ->assertRedirect(route('home.index'));
    }

    public function test_admin_can_preview_store_and_delete(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->postJson(route('admin.reading-plans.preview'), ['plan_text' => $this->planText()])
            ->assertOk()->assertJson(['days' => 2, 'chapters' => 6, 'errors' => []]);

        $plan = $this->savePlan();
        $this->assertSame(2, $plan->total_days);
        $this->assertSame(6, $plan->total_chapters);

        $this->actingAs($admin)->get(route('admin.reading-plans'))->assertOk()->assertSee('Test Plan');
        $this->actingAs($admin)->delete(route('admin.reading-plans.destroy', $plan))->assertRedirect();
        $this->assertSame(0, ReadingPlan::count());
    }

    public function test_store_rejects_invalid_text(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->post(route('admin.reading-plans.store'), ['plan_text' => "Name: X\nDay 1: Narnia 1"])
            ->assertSessionHasErrors('plan_text');
        $this->assertSame(0, ReadingPlan::count());
    }

    public function test_only_one_active_plan_and_progress_follows_reads(): void
    {
        $plan = $this->savePlan();
        $user = User::factory()->create();
        $translation = Translation::create(['name' => 'KJV']);

        $this->actingAs($user)->post(route('reading-plans.start', $plan))->assertRedirect();
        $this->actingAs($user)->post(route('reading-plans.start', $plan))->assertSessionHas('error');
        $this->assertSame(1, UserReadingPlan::count());

        $progress = UserReadingPlan::current()->progress();
        $this->assertSame(0, $progress['done']);
        $this->assertSame($this->matthew->id, $progress['next']->book_id);
        $this->assertSame(1, $progress['next']->chapter_number);

        DB::table('user_reads')->insert([
            'user_id' => $user->id, 'book_id' => $this->matthew->id, 'chapter_number' => 1,
            'translation_id' => $translation->id, 'read_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $progress = UserReadingPlan::current()->progress();
        $this->assertSame(1, $progress['done']);
        $this->assertSame(2, $progress['next']->chapter_number);
    }

    public function test_reads_before_start_do_not_count(): void
    {
        $plan = $this->savePlan();
        $user = User::factory()->create();
        $translation = Translation::create(['name' => 'KJV']);

        DB::table('user_reads')->insert([
            'user_id' => $user->id, 'book_id' => $this->matthew->id, 'chapter_number' => 1,
            'translation_id' => $translation->id, 'read_at' => now()->subDays(3), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->actingAs($user)->post(route('reading-plans.start', $plan));
        $this->assertSame(0, UserReadingPlan::current()->progress()['done']);
    }

    public function test_dashboard_card_and_reader_only_with_active_plan(): void
    {
        $plan = $this->savePlan();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('home.index'))->assertOk()->assertDontSee('Continue Reading');

        $this->actingAs($user)->post(route('reading-plans.start', $plan));

        $this->actingAs($user)->get(route('home.index'))->assertOk()->assertSee('Continue Reading')->assertSee('Test Plan');
        $this->actingAs($user)->get(route('translations.index'))->assertOk()
            ->assertSee('"book_id":'.$this->matthew->id, false);
        $this->actingAs($user)->get(route('topics.index'))->assertOk()->assertSee('Reading Plans');
    }

    public function test_abandon_frees_user_to_start_another(): void
    {
        $plan = $this->savePlan();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('reading-plans.start', $plan));
        $this->actingAs($user)->post(route('reading-plans.abandon', UserReadingPlan::active()->first()))->assertRedirect();
        $this->assertNull(UserReadingPlan::current());
        $this->actingAs($user)->post(route('reading-plans.start', $plan))->assertSessionMissing('error');
    }

    public function test_import_from_directory_is_idempotent_and_skips_without_books(): void
    {
        $dir = sys_get_temp_dir().'/plans-'.uniqid();
        mkdir($dir);
        file_put_contents($dir.'/a.txt', $this->planText());

        $this->assertSame(['Test Plan'], ReadingPlan::importFromDirectory($dir));
        $this->assertSame([], ReadingPlan::importFromDirectory($dir));
        $this->assertSame(1, ReadingPlan::count());
        $this->assertSame(6, ReadingPlan::first()->total_chapters);

        file_put_contents($dir.'/b.txt', "Name: Bad\nDay 1: Narnia 1\n");
        $this->expectException(\RuntimeException::class);
        ReadingPlan::importFromDirectory($dir);
    }

    public function test_import_does_nothing_on_a_fresh_install_without_books(): void
    {
        DB::table('chapters')->delete();
        DB::table('books')->delete();

        $this->assertSame([], ReadingPlan::importFromDirectory());
        $this->assertSame(0, ReadingPlan::count());
    }

    public function test_plan_preview_lists_days_with_collapsed_ranges(): void
    {
        $plan = $this->savePlan();
        $user = User::factory()->create();

        $this->actingAs($user)->getJson(route('reading-plans.show', $plan))
            ->assertOk()
            ->assertJsonPath('name', 'Test Plan')
            ->assertJsonCount(2, 'days')
            ->assertJsonPath('days.0.readings', 'Matthew 1-2; Psalms 1')
            ->assertJsonPath('days.1.readings', 'Matthew 3; 1 John 1-2');
    }

    public function test_next_in_plan_skips_current_and_prefers_later_chapters(): void
    {
        $plan = $this->savePlan();
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('reading-plans.start', $plan));

        // Not in the plan's order: first unread chapter is Matthew 1
        $this->actingAs($user)->getJson(route('reading-plans.next', ['book_id' => $this->firstJohn->id, 'chapter' => 2]))
            ->assertJsonPath('next.book_id', $this->matthew->id)->assertJsonPath('next.chapter', 1);

        // Viewing Matthew 1 (unread): next is the following plan chapter, not Matthew 1 again
        $this->actingAs($user)->getJson(route('reading-plans.next', ['book_id' => $this->matthew->id, 'chapter' => 1]))
            ->assertJsonPath('next.book_id', $this->matthew->id)->assertJsonPath('next.chapter', 2);

        // Jumping around: from Psalms 1 the plan continues to Matthew 3 (day 2)
        $this->actingAs($user)->getJson(route('reading-plans.next', ['book_id' => $this->psalms->id, 'chapter' => 1]))
            ->assertJsonPath('next.book_id', $this->matthew->id)->assertJsonPath('next.chapter', 3)->assertJsonPath('next.day', 2);
    }

    public function test_next_in_plan_is_null_without_an_active_plan(): void
    {
        $this->actingAs(User::factory()->create())->getJson(route('reading-plans.next'))
            ->assertOk()->assertJson(['next' => null]);
    }
}
