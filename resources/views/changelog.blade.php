@extends('base.layout')

@section('title', "What's New")

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <h3 class="font-weight-bold mb-1" style="color: var(--sword-navy);">What's New</h3>
        <p class="page-subtitle mb-0">A record of updates and improvements to Sword App</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 col-12">

        {{-- ── v1.23.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.23</span>
                <div>
                    <div class="changelog-title">Bible Reading Plans</div>
                    <div class="changelog-date">December 2026</div>
                </div>
                <span class="badge changelog-badge-latest ms-auto">Latest</span>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Reading Plans tab on the Study page: browse plans, see length and books covered, and start one with a projected finish date
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Dashboard card showing reading plan progress with a Continue Reading button
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            The Bible reader opens at your next chapter when a reading plan is active
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.22.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.22</span>
                <div>
                    <div class="changelog-title">Noted Verses in Topic Study</div>
                    <div class="changelog-date">November 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Related Verses on a topic are shaded gray when you've already used that verse in one of your study notes — and it updates live as you add or delete notes
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Verses you link in the Add Note window now show their full text, so you can read them while you write
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Verses in a topic note now appear in Bible order, and consecutive verses (like Hebrews 9:26, 27 and 28) are combined into one passage — "Hebrews 9:26-28" — with the text as a single paragraph
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Verse search now matches references from the start (typing "john" no longer returns 1, 2 and 3 John) and lists every translation of an exact verse before longer matches
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.21.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.21</span>
                <div>
                    <div class="changelog-title">Topic Study &amp; Verse Modal Updates</div>
                    <div class="changelog-date">November 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Related Verses on a topic now have a button on the right to remove verses that match a keyword out of context — they stay hidden when you refresh
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Mark a topic study as finished (and undo it) — it's saved for your user only
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Add your topic study notes (with their linked verses) to your weekly digest with the new "Topic Study Notes" toggle
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Notes on a topic study now show the full text of each linked verse, not just the reference
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Copy button in the verse modal copies the verse text (including any added verses) to your clipboard
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Simplified the verse modal: removed the Formatting section
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.20.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.20</span>
                <div>
                    <div class="changelog-title">Edit Read Dates</div>
                    <div class="changelog-date">October 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            You can now edit the date of an entry in your Profile's Reading History — handy when you read but forgot to mark it, so your streak stays intact
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.19.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.19</span>
                <div>
                    <div class="changelog-title">Install Sword & Offline Mode</div>
                    <div class="changelog-date">October 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Sword can now be installed as an app from Chrome ("Install App"), and a new opt-in Offline Mode (enable it from your Profile page) lets you keep reading Bible text, comments, prayers, and highlights with no connection — new comments, prayers, highlights, and digest reflections created while offline sync automatically once you're back online
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.18.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.18</span>
                <div>
                    <div class="changelog-title">Proverbs Verse Groups</div>
                    <div class="changelog-date">September 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Admins can now recategorize Proverbs verses into custom topical groups from a new "Proverbs" tab on the Study page, then read Proverbs group-by-group instead of chapter-by-chapter
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.17.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.17</span>
                <div>
                    <div class="changelog-title">Duplicate Verse Fix</div>
                    <div class="changelog-date">September 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            ESV and MSG verses (including Genesis) were showing twice on the Translations page due to duplicate rows left over from a data seeding migration; the duplicates have been merged and a database constraint now prevents this from happening again
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.16.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.16</span>
                <div>
                    <div class="changelog-title">Accountability Check-Ins</div>
                    <div class="changelog-date">September 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            New Accountability tab on the All Digests page — check in on time in the Word, prayer, fellowship, and touch with your Corner Man, then rate your overall week and share a praise and a prayer request
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            No account needed to fill out a check-in — anyone can complete one and generate a share link; sign in to keep a private history of past check-ins
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Shared check-in links support comments from your Corner Man, with a notification when they respond
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.15.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.15</span>
                <div>
                    <div class="changelog-title">Whole Word Search & Highlighted Verses</div>
                    <div class="changelog-date">July 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            "Whole word only" toggle on the search results page — switch it on to match "tent" without matching "attention", or leave it off to match "command" within "commandment"
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Commentary page now lists all of your highlighted verses at the bottom, with filter buttons for Important, Prophecy, Promise, and Command
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.14.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.14</span>
                <div>
                    <div class="changelog-title">Cross References</div>
                    <div class="changelog-date">July 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            New cross-reference button on the Read &amp; Compare page opens a side panel for linking a verse in the current chapter to a correlating verse anywhere in the Bible
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Select2 lookup to find the target verse by reference or keyword, with a live text preview before you link it
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Linked verses show a small † marker in the reading text, with a footnote list underneath the chapter linking straight to the correlating passage
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Cross references are shared across all users and stay attached to a verse regardless of which translation you're reading
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Verse highlighting now applies to a whole selected range at once instead of one verse at a time
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Admin-only section editor for bulk-editing section titles and paragraph breaks across an entire chapter
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.13.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.13</span>
                <div>
                    <div class="changelog-title">Prayer Prompts &amp; Book Study</div>
                    <div class="changelog-date">June 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Prayer prompts — set a default prompt or a different one for each day of the week, stored per user
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Today's prompt appears at the top of the New Prayer modal to guide your entry
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Manage Prompts button on the Prayers page opens a modal to edit all day-specific and default prompts in one place
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Book study sidebar now shows highlighted verse counts by category (Important, Prophecy, Promise, Command)
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Reading progress breakdown by translation — each version you've read shows chapters completed with a progress bar
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Study timeline shows when you started the study, last read date, and completion date
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Notifications page loads 10 at a time with a More link to incrementally fetch older notifications
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.12.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.12</span>
                <div>
                    <div class="changelog-title">Streak Notification Improvements</div>
                    <div class="changelog-date">June 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Digest added to the sidebar and mobile navigation for quick access
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Memory button in the verse commentary modal — click to jump to the Memory page with that verse pre-loaded into the new goal form
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Long comments on the Commentary page now expand inline with a More / Less link instead of being hard-truncated
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Verse section formatting (line breaks, section titles) is now stored on the verse itself and shared across all users — formatting appears consistently everywhere the verse is read
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Streak notifications now only show the highest milestone reached — hitting 14 days no longer also fires the 7-day notification on the same day
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Added streak milestones for 60, 200, 300, and 365 days (one year)
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.11.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.11</span>
                <div>
                    <div class="changelog-title">Multi-Verse Commentary & Landing Page</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Verse modal now supports range comments — use the + button to expand the selection to the next verse, and − to shrink it back; comments are saved against the full range
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Login page now includes a full landing page below the fold — highlights all major features with navy &amp; gold theme, ACTS prayer model breakdown, scripture showcase, and a create-account CTA
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.10.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.10</span>
                <div>
                    <div class="changelog-title">Reader & Modal Polish</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Quick next-chapter arrow added to the reader selector bar — jump forward without scrolling to the bottom nav
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Navigating to a different book with the Prev / Next buttons now correctly updates the Book dropdown
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Missing icons in modal section headers across the Chapter Notes, New Topic, Edit Topic, and New Memory Goal modals
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Scripture Quiz now presents the full passage at once instead of stepping through verse by verse — type the entire passage from memory, then review a word-level diff showing exactly which words were wrong or missing
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.9.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.9</span>
                <div>
                    <div class="changelog-title">Digest Edits & Polish</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Edit a saved digest before sharing it — pre-share digests now have an Edit button on the history and detail views so you can tweak toggles, reflections, and notes without starting over
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Shared digest now shows the verse text beneath each verse commentary note, matching the private digest view
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Long prayers on the shared digest are now collapsible with More / Less toggles instead of being hard-truncated
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Commentary notes across the weekly, saved, and shared digests now sort chronologically (oldest first) and show the date the note was written
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Daily notifications now generate at 4 AM so reminders are waiting when you wake up
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Bible Read progress on the dashboard now counts each chapter once — re-reading the same chapter no longer inflates the total
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            "No prayers logged this week" notification now holds off until Wednesday, giving the week a chance to start
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Saving a verse edit on the Translations page no longer jumps the page to the top — scroll position is preserved while verses reload
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.8.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.8</span>
                <div>
                    <div class="changelog-title">Book Studies, Digest Comments & Polish</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Book Studies — track active and completed book-by-book studies from the Topics page, with progress indicators and a "Study Complete" button on the book study view
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Guest Comments on Shared Digests — anyone with a share link can now leave a named or anonymous comment; comments notify the digest owner and appear on the digest detail view
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Digest commentary now shows the actual verse text beneath each verse note, making it easier to read without jumping to the Bible
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Long comments and prayers in the digest are now collapsible with More / Less toggles instead of being hard-truncated
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Memory verse section in digest now shows a "Still working on…" label above in-progress sets
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Dashboard now shows a total memorized verse count alongside active memory cards
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Section Title input in the verse commentary modal now auto-title-cases as you type
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Favorite button moved into the Highlight section header for a cleaner modal layout
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Prayers now sort newest-first on the prayers page
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            HTML entities in commentary section titles decoded correctly when loading the verse modal
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.7.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.7</span>
                <div>
                    <div class="changelog-title">Scripture Memory Quiz</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Scripture Memory Flashcard Quiz — each active memory card now has a Quiz button that opens an interactive modal to drill your verses
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Quiz shows the verse reference, you type from memory, then reveal the correct text — the system automatically scores how closely your answer matches
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Mastery badge on each memory card shows your average quiz score across all verses in that set, updating live after each attempt
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Quiz session summary shows per-verse similarity scores and all-time mastery percentages
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Verse text on memory cards is hidden while the quiz modal is open so you can't peek at the answer
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.6.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.6</span>
                <div>
                    <div class="changelog-title">Digest & Memory Improvements</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Memory page: click any verse reference on a completed goal to see a modal with the full verse text
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Memory page: days elapsed on completed goals now rounds to the nearest whole day instead of truncating
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Weekly digest memory section now shows the full verse reference and text for any sets completed that week
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Weekly digest now calls out newly started memory goals with their verse references
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Commentary snippets in the digest now have a "More" link to expand the full text inline
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Digest form: optional description field on Fruits of the Spirit to explain why those areas are on your heart
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Digest form: optional description field on Idols to Surrender for personal reflection
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Digest form: Sermon Notes section to capture theme, takeaways, and questions from the week's sermon
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Digest form redesigned as a single centered column — cleaner to fill out on any screen size
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.5.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.5</span>
                <div>
                    <div class="changelog-title">Multi-User Support</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Verse highlights, favorites, and section formatting are now per-user — changes you make are only visible to you
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Book study notes (author, timeframe, description, history, themes) are now per-user
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Topics and topic notes are now per-user — each user builds their own set of study topics independently
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Dashboard greeting now shows your first name
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Dashboard verse count now shows the correct total Bible verse count for all users, not 0 for new accounts
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Dashboard topic count now reflects only your own topics
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.4.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.4</span>
                <div>
                    <div class="changelog-title">Digest History, Reading Log & Dashboard</div>
                    <div class="changelog-date">May 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Digest history page — browse all past weekly digests, view them in-app, and share any saved digest at any time
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            "Complete Digest" replaces "Share" — save your weekly reflection privately or generate a shareable link; digests are now preserved even if never shared
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Saturday reminder notification when the week's digest hasn't been filled out yet
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Reading activity heatmap now spans Jan–Dec of the current year instead of a rolling 52-week window
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Current streak now correctly shows days even when today hasn't been read yet; longest streak calculation fixed
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            "Mark as Read" now logs every read session as a separate record, building a full reading history rather than overwriting
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Active memory verse displayed on the dashboard for quick reference
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Study page link appears under the book title on the Read page
                        </li>
                        <li>
                            <span class="changelog-tag tag-fix">Fix</span>
                            Changing Bible version on the Read page no longer resets the current chapter
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Prayer counts in the digest and weekly stats now reflect unique prayer sessions per day, not per type
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Notifications job scheduled to run automatically daily at 8am
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.3.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.3</span>
                <div>
                    <div class="changelog-title">In-App Notifications</div>
                    <div class="changelog-date">April 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Notification bell in the navbar shows a live unread count that disappears when everything is read
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Notifications page lists all updates with read/unread state and direct links to relevant sections
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Reading streak milestones (7, 14, 30, 100 days) generate automatic congratulations
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Prayer reminder when no prayers have been logged this week
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Alert when a memory verse set is expiring within 3 days
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            GenerateNotifications job can be run manually or scheduled; includes a static announce() helper for app-wide broadcasts
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.2.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.2</span>
                <div>
                    <div class="changelog-title">Verse Keywords & ESV</div>
                    <div class="changelog-date">April 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            ESV translation imported and available across all reading and study views
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            DetermineKeyWords job extracts meaningful keywords from every verse, filtering common words — used for search and topic discovery
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Weekly digest updated with richer stats, shareable links, and configurable sections (chapters, prayers, commentary, memory, past notes)
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Read page and user profile enhancements
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.1.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.1</span>
                <div>
                    <div class="changelog-title">Highlights, Favorites & Sharing</div>
                    <div class="changelog-date">Early 2026</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Verse highlighting — mark passages for quick visual reference while reading
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Verse favorites — save verses to a personal collection
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Shareable weekly digest — generate a public link to your weekly Bible study summary to share with a group or mentor
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Book timeframes and author descriptions for historical context
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Text-to-voice reading on verse pages
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Reading activity heatmap on the dashboard — visualize your study patterns over the past year
                        </li>
                        <li>
                            <span class="changelog-tag tag-improved">Improved</span>
                            Dashboard redesigned with streak tracking, longest streak, and weekly digest preview
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Admin users page for managing accounts
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ── v1.0.0 ──────────────────────────────────────────────── --}}
        <div class="changelog-entry mb-4">
            <div class="changelog-header d-flex align-items-center gap-3 mb-3">
                <span class="changelog-version">v1.0</span>
                <div>
                    <div class="changelog-title">Initial Release</div>
                    <div class="changelog-date">2025</div>
                </div>
            </div>
            <div class="card changelog-card">
                <div class="card-body">
                    <ul class="changelog-list">
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Multi-translation Bible reader (KJV, NIV, NLT, ESV) with chapter navigation and read-tracking
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Verse and chapter commentary — write personal notes anchored to specific passages
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Prayer journal with type categorization and date-based history
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Topics — create study topics and attach related verses from across translations
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Memory verse sets with start/end dates, verse selection, and completion tracking
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Full-text verse search across all loaded translations
                        </li>
                        <li>
                            <span class="changelog-tag tag-new">New</span>
                            Default translation preference saved to your profile
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    
</div>

<style>
.changelog-version {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--sword-gold);
    letter-spacing: -0.02em;
    line-height: 1;
    min-width: 3rem;
    font-variant-numeric: tabular-nums;
}
.changelog-title {
    font-weight: 700;
    color: var(--sword-navy);
    font-size: 0.97rem;
    line-height: 1.2;
}
.changelog-date {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 2px;
}
.changelog-badge-latest {
    font-size: 0.65rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    background: rgba(201,168,76,0.15);
    color: var(--sword-gold);
    border: 1px solid rgba(201,168,76,0.35);
    font-weight: 700;
    padding: 3px 8px;
}
.changelog-card {
    border-top: 3px solid var(--sword-gold);
    border-radius: 8px;
}
.changelog-list {
    list-style: none;
    margin: 0;
    padding: 0;
}
.changelog-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 7px 0;
    font-size: 0.88rem;
    color: #374151;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
.changelog-list li:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.changelog-list li:first-child {
    padding-top: 0;
}
.changelog-tag {
    flex-shrink: 0;
    display: inline-block;
    min-width: 4.8rem;
    text-align: center;
    font-size: 0.6rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    padding: 2px 7px;
    border-radius: 3px;
    line-height: 1.6;
    margin-top: 2px;
}
.tag-new      { background: rgba(70,77,238,0.1);  color: #464dee; }
.tag-improved { background: rgba(201,168,76,0.15); color: #a07820; }
.tag-fix      { background: rgba(22,163,74,0.1);   color: #16a34a; }
</style>

@endsection
