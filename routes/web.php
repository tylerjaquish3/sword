<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\AdminReadingPlanController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\ReadingPlanController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemoryController;
use App\Http\Controllers\PrayerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProverbsGroupController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\CommentaryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\DigestController;
use App\Http\Controllers\SharedDigestController;
use App\Http\Controllers\AccountabilityController;
use App\Http\Controllers\AccountabilityCheckInController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PrayerPromptController;
use App\Http\Controllers\VerseFavoriteController;
use App\Http\Controllers\VerseHighlightController;
use App\Http\Controllers\VerseLinkController;
use App\Http\Controllers\BookStudyController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\OfflineBundleController;
use App\Http\Controllers\OfflineReaderController;
use Illuminate\Support\Facades\Route;

// Mail preview (local development only)
if (app()->environment('local')) {
    Route::get('/mail-preview/account-activated', function () {
        $user = \App\Models\User::first() ?? new \App\Models\User(['name' => 'Jane Doe', 'email' => 'jane@example.com']);

        return new \App\Mail\AccountActivated($user);
    });
}

// PWA manifest
Route::get('/manifest.json', function () {
    return response(file_get_contents(public_path('manifest.json')), 200, [
        'Content-Type' => 'application/manifest+json',
    ]);
});

// Service worker
Route::get('/sw.js', function () {
    return response(file_get_contents(public_path('sw.js')), 200, [
        'Content-Type' => 'application/javascript',
    ]);
});

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Public shared digest (no auth required)
Route::get('/shared/digest/{uuid}', [SharedDigestController::class, 'show'])->name('digest.shared.show');
Route::post('/shared/digest/{uuid}/comments', [SharedDigestController::class, 'storeComment'])->name('digest.shared.comment');

// Public accountability check-in (no auth required — anyone can create and share one)
Route::get('/accountability/create', [AccountabilityCheckInController::class, 'create'])->name('accountability.create');
Route::post('/accountability', [AccountabilityCheckInController::class, 'store'])->name('accountability.store');
Route::get('/accountability/share/{uuid}/link', [AccountabilityCheckInController::class, 'link'])->name('accountability.share.link');
Route::get('/shared/accountability/{uuid}', [AccountabilityCheckInController::class, 'show'])->name('accountability.shared.show');
Route::post('/shared/accountability/{uuid}/comments', [AccountabilityCheckInController::class, 'storeComment'])->name('accountability.shared.comment');


// All application routes require authentication
Route::middleware('auth')->group(function () {

    // Redirect / to /home
    Route::redirect('/', '/home');

    Route::get('/home', [HomeController::class, 'index'])->name('home.index');
    Route::get('/changelog', fn() => view('changelog'))->name('changelog');
    Route::get('/offline-reader', [OfflineReaderController::class, 'index'])->name('offline-reader.index');
    Route::get('/offline-reader/prayers', [OfflineReaderController::class, 'prayers'])->name('offline-reader.prayers');
    Route::get('/offline-reader/digest', [OfflineReaderController::class, 'digest'])->name('offline-reader.digest');
    Route::get('/offline-reader/unavailable', [OfflineReaderController::class, 'unavailable'])->name('offline-reader.unavailable');
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profile/default-translation', [ProfileController::class, 'updateDefaultTranslation'])->name('profile.default-translation');
    Route::patch('/profile/offline-mode', [ProfileController::class, 'updateOfflineMode'])->name('profile.offline-mode');
    Route::patch('/profile/reads/{read}', [ProfileController::class, 'updateReadDate'])->name('profile.reads.update');

    // Offline API routes
    Route::get('/api/offline/bundle', [OfflineBundleController::class, 'show'])->name('offline.bundle');

    // Book routes
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::get('/books/{book}/study', [BookController::class, 'study'])->name('books.study');
    Route::put('/books/{book}/study', [BookController::class, 'updateStudy'])->name('books.update-study');

    // Chapter routes
    Route::group(['prefix' => 'chapters'], function () {
        Route::get('/lookup', [ChapterController::class, 'lookup']);
        Route::get('/comments', [ChapterController::class, 'getComments']);
        Route::get('/read-status', [ChapterController::class, 'readStatus']);
        Route::post('/mark-read', [ChapterController::class, 'markRead']);
        Route::get('/last-read', [ChapterController::class, 'lastRead']);
        Route::post('/{chapter}/comment', [ChapterController::class, 'storeComment']);
    });

    // Commentary routes
    Route::get('/commentary', [CommentaryController::class, 'index'])->name('commentary.index');
    Route::get('/commentary/create', [CommentaryController::class, 'create'])->name('commentary.create');
    Route::post('/commentary', [CommentaryController::class, 'store'])->name('commentary.store');

    // Chapter comment routes
    Route::get('/commentary/chapter/{chapterComment}/edit', [CommentaryController::class, 'editChapter'])->name('commentary.edit-chapter');
    Route::put('/commentary/chapter/{chapterComment}', [CommentaryController::class, 'updateChapter'])->name('commentary.update-chapter');
    Route::delete('/commentary/chapter/{chapterComment}', [CommentaryController::class, 'destroyChapter'])->name('commentary.destroy-chapter');

    // Verse comment routes
    Route::get('/commentary/verse/{verseComment}/edit', [CommentaryController::class, 'editVerse'])->name('commentary.edit-verse');
    Route::put('/commentary/verse/{verseComment}', [CommentaryController::class, 'updateVerse'])->name('commentary.update-verse');
    Route::delete('/commentary/verse/{verseComment}', [CommentaryController::class, 'destroyVerse'])->name('commentary.destroy-verse');

    Route::delete('prayers/date', [PrayerController::class, 'destroyByDate'])->name('prayers.destroyByDate');
    Route::resource('prayers', PrayerController::class);
    Route::post('/prayer-prompts/sync', [PrayerPromptController::class, 'sync'])->name('prayer-prompts.sync');
    Route::get('/topics/verse-search', [TopicController::class, 'verseSearch'])->name('topics.verse-search');
    Route::resource('topics', TopicController::class);
    Route::post('/topics/{topic}/complete', [TopicController::class, 'complete'])->name('topics.complete');
    Route::post('/topics/{topic}/uncomplete', [TopicController::class, 'uncomplete'])->name('topics.uncomplete');
    Route::post('/topics/{topic}/notes', [TopicController::class, 'storeNote'])->name('topics.notes.store');
    Route::post('/topics/{topic}/exclude-reference', [TopicController::class, 'excludeReference'])->name('topics.exclude-reference');
    Route::delete('/topics/{topic}/exclude-reference', [TopicController::class, 'restoreReference'])->name('topics.restore-reference');
    Route::delete('/topics/notes/{note}', [TopicController::class, 'destroyNote'])->name('topics.notes.destroy');

    Route::post('/book-studies', [BookStudyController::class, 'store'])->name('book-studies.store');
    Route::post('/book-studies/{bookStudy}/complete', [BookStudyController::class, 'complete'])->name('book-studies.complete');
    Route::delete('/book-studies/{bookStudy}', [BookStudyController::class, 'destroy'])->name('book-studies.destroy');

    // Digest routes
    Route::get('/digest/weekly', [DigestController::class, 'weekly'])->name('digest.weekly');
    Route::get('/digest/history', [DigestController::class, 'history'])->name('digest.history');
    Route::get('/digest/complete', [SharedDigestController::class, 'create'])->name('digest.complete.create');
    Route::post('/digest/complete', [SharedDigestController::class, 'store'])->name('digest.complete.store');
    Route::get('/digest/share/{uuid}/link', [SharedDigestController::class, 'link'])->name('digest.share.link');
    Route::post('/digest/{shared}/share', [DigestController::class, 'markShared'])->name('digest.mark-shared');
    Route::get('/digest/{shared}/edit', [SharedDigestController::class, 'edit'])->name('digest.edit');
    Route::put('/digest/{shared}', [SharedDigestController::class, 'update'])->name('digest.update');
    Route::delete('/digest/{shared}', [DigestController::class, 'destroy'])->name('digest.destroy');
    Route::get('/digest/{shared}', [DigestController::class, 'show'])->name('digest.show');
    // Legacy alias so old /digest/share links still work
    Route::get('/digest/share', [SharedDigestController::class, 'create'])->name('digest.share.create');
    Route::post('/digest/share', [SharedDigestController::class, 'store'])->name('digest.share.store');

    // Accountability routes (owner-only; creation itself is public, see above)
    Route::post('/accountability/{checkIn}/share', [AccountabilityController::class, 'markShared'])->name('accountability.mark-shared');
    Route::get('/accountability/{checkIn}/edit', [AccountabilityCheckInController::class, 'edit'])->name('accountability.edit');
    Route::put('/accountability/{checkIn}', [AccountabilityCheckInController::class, 'update'])->name('accountability.update');
    Route::delete('/accountability/{checkIn}', [AccountabilityController::class, 'destroy'])->name('accountability.destroy');
    Route::get('/accountability/{checkIn}', [AccountabilityController::class, 'show'])->name('accountability.show');

    // Memory routes
    Route::resource('memory', MemoryController::class)->except(['create', 'show', 'edit']);
    Route::post('/memory/{memory}/complete', [MemoryController::class, 'complete'])->name('memory.complete');
    Route::post('/memory/{memory}/uncomplete', [MemoryController::class, 'uncomplete'])->name('memory.uncomplete');
    Route::get('/memory/verses', [MemoryController::class, 'getVerses'])->name('memory.verses');

    // Quiz routes
    Route::post('/quiz/attempt', [QuizController::class, 'attempt'])->name('quiz.attempt');

    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::post('/verse-favorites/toggle', [VerseFavoriteController::class, 'toggle'])->name('verse-favorites.toggle');
    Route::post('/verse-highlights/toggle', [VerseHighlightController::class, 'toggle'])->name('verse-highlights.toggle');

    Route::group(['prefix' => 'verse-links'], function () {
        Route::get('/search', [VerseLinkController::class, 'search'])->name('verse-links.search');
        Route::get('/', [VerseLinkController::class, 'index'])->name('verse-links.index');
        Route::post('/', [VerseLinkController::class, 'store'])->name('verse-links.store');
        Route::delete('/{verseLink}', [VerseLinkController::class, 'destroy'])->name('verse-links.destroy');
    });

    Route::group(['prefix' => 'translations'], function () {
        Route::get('/verses', [TranslationController::class, 'verses']);
        Route::get('/verse/{verse}', [TranslationController::class, 'getVerse']);
        Route::get('/verse-by-location', [TranslationController::class, 'getVerseByLocation']);
        Route::put('/verse/{verse}', [TranslationController::class, 'updateVerse']);

        Route::middleware('admin')->group(function () {
            Route::get('/section-editor', [TranslationController::class, 'sectionEditorVerses'])->name('translations.section-editor.index');
            Route::put('/section-editor', [TranslationController::class, 'updateSectionEditor'])->name('translations.section-editor.update');
        });
    });
    Route::resource('translations', TranslationController::class);

    // Reading plans (users)
    Route::get('/reading-plans/active/next', [ReadingPlanController::class, 'next'])->name('reading-plans.next');
    Route::get('/reading-plans/{readingPlan}', [ReadingPlanController::class, 'show'])->name('reading-plans.show');
    Route::post('/reading-plans/{readingPlan}/start', [ReadingPlanController::class, 'start'])->name('reading-plans.start');
    Route::post('/reading-plans/active/{userReadingPlan}/abandon', [ReadingPlanController::class, 'abandon'])->name('reading-plans.abandon');

    // Proverbs verse groups (admin-only for now)
    Route::middleware('admin')->group(function () {
        Route::get('/proverbs-groups', [ProverbsGroupController::class, 'index'])->name('proverbs-groups.index');
        Route::post('/proverbs-groups', [ProverbsGroupController::class, 'store'])->name('proverbs-groups.store');
        Route::put('/proverbs-groups/{proverbsGroup}', [ProverbsGroupController::class, 'update'])->name('proverbs-groups.update');
        Route::delete('/proverbs-groups/{proverbsGroup}', [ProverbsGroupController::class, 'destroy'])->name('proverbs-groups.destroy');
        Route::post('/proverbs-groups/assign', [ProverbsGroupController::class, 'assign'])->name('proverbs-groups.assign');
        Route::get('/proverbs-groups/unassigned/read', [ProverbsGroupController::class, 'readUnassigned'])->name('proverbs-groups.read-unassigned');
        Route::get('/proverbs-groups/{proverbsGroup}/read', [ProverbsGroupController::class, 'read'])->name('proverbs-groups.read');
    });

    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
        Route::get('/admin/formatting', [AdminController::class, 'formatting'])->name('admin.formatting');
        Route::get('/admin/users/{user}', [AdminController::class, 'show'])->name('admin.users.show');
        Route::post('/admin/users/{user}/activate', [AdminController::class, 'activate'])->name('admin.users.activate');
        Route::post('/admin/users/{user}/deactivate', [AdminController::class, 'deactivate'])->name('admin.users.deactivate');
        Route::delete('/admin/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');

        Route::get('/admin/reading-plans', [AdminReadingPlanController::class, 'index'])->name('admin.reading-plans');
        Route::post('/admin/reading-plans/preview', [AdminReadingPlanController::class, 'preview'])->name('admin.reading-plans.preview');
        Route::post('/admin/reading-plans', [AdminReadingPlanController::class, 'store'])->name('admin.reading-plans.store');
        Route::delete('/admin/reading-plans/{readingPlan}', [AdminReadingPlanController::class, 'destroy'])->name('admin.reading-plans.destroy');
    });

});
