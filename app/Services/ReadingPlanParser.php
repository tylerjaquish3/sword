<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Facades\DB;

/**
 * Parses admin-supplied plain text into a reading plan.
 *
 * Format:
 *   Name: Gospels in 30 Days
 *   Description: Optional text
 *   Day 1: Matthew 1-3; Psalm 1
 *   Day 2: Mark
 */
class ReadingPlanParser
{
    private const ALIASES = [
        'psalm' => 'psalms', 'ps' => 'psalms', 'psa' => 'psalms',
        'song of songs' => 'song of solomon', 'songs' => 'song of solomon', 'sos' => 'song of solomon',
        'gen' => 'genesis', 'ex' => 'exodus', 'exo' => 'exodus', 'lev' => 'leviticus', 'num' => 'numbers',
        'deut' => 'deuteronomy', 'deu' => 'deuteronomy', 'josh' => 'joshua', 'judg' => 'judges',
        'neh' => 'nehemiah', 'esth' => 'esther', 'prov' => 'proverbs', 'pro' => 'proverbs',
        'eccl' => 'ecclesiastes', 'ecc' => 'ecclesiastes', 'isa' => 'isaiah', 'jer' => 'jeremiah',
        'lam' => 'lamentations', 'ezek' => 'ezekiel', 'dan' => 'daniel', 'hos' => 'hosea',
        'obad' => 'obadiah', 'mic' => 'micah', 'nah' => 'nahum', 'hab' => 'habakkuk',
        'zeph' => 'zephaniah', 'hag' => 'haggai', 'zech' => 'zechariah', 'mal' => 'malachi',
        'matt' => 'matthew', 'mat' => 'matthew', 'mk' => 'mark', 'lk' => 'luke', 'jn' => 'john',
        'rom' => 'romans', 'gal' => 'galatians', 'eph' => 'ephesians', 'phil' => 'philippians',
        'col' => 'colossians', 'tit' => 'titus', 'philem' => 'philemon', 'heb' => 'hebrews',
        'jas' => 'james', 'rev' => 'revelation', 'revelations' => 'revelation',
    ];

    private const ORDINAL_BOOKS = [
        'sam' => 'samuel', 'sm' => 'samuel', 'kgs' => 'kings', 'ki' => 'kings', 'kin' => 'kings',
        'chron' => 'chronicles', 'chr' => 'chronicles', 'cor' => 'corinthians', 'co' => 'corinthians',
        'thess' => 'thessalonians', 'thes' => 'thessalonians', 'th' => 'thessalonians',
        'tim' => 'timothy', 'ti' => 'timothy', 'pet' => 'peter', 'pe' => 'peter', 'pt' => 'peter',
        'jn' => 'john', 'jhn' => 'john',
    ];

    /** @var array<string,Book> normalized name => book */
    private array $books = [];

    /** @var array<int,int> book id => chapter count */
    private array $chapterCounts = [];

    public function __construct()
    {
        foreach (Book::withoutGlobalScopes()->get() as $book) {
            $this->books[$this->normalize($book->name)] = $book;
        }

        $this->chapterCounts = DB::table('chapters')
            ->select('book_id', DB::raw('COUNT(*) as c'))
            ->groupBy('book_id')
            ->pluck('c', 'book_id')
            ->all();
    }

    /**
     * @return array{name:?string,description:?string,days:array<int,array{day:int,chapters:array<int,array{book_id:int,chapter:int}>}>,errors:array<int,string>}
     */
    public function parse(string $text): array
    {
        $name = null;
        $description = null;
        $days = [];
        $errors = [];

        foreach (preg_split('/\r\n|\r|\n/', $text) as $i => $line) {
            $lineNo = $i + 1;
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (preg_match('/^name\s*:\s*(.+)$/i', $line, $m)) {
                $name = trim($m[1]);
            } elseif (preg_match('/^description\s*:\s*(.*)$/i', $line, $m)) {
                $description = trim($m[1]) ?: null;
            } elseif (preg_match('/^day\s*(\d+)\s*[:.\-]\s*(.+)$/i', $line, $m)) {
                $dayNo = (int) $m[1];
                $expected = count($days) + 1;
                if ($dayNo !== $expected) {
                    $errors[] = "Line {$lineNo}: expected Day {$expected} but found Day {$dayNo}.";
                }

                $chapters = [];
                $lineHadError = false;
                foreach (preg_split('/[;,](?=\s*(?:\d\s*)?[A-Za-z])|;/', $m[2]) as $segment) {
                    $segment = trim($segment);
                    if ($segment === '') {
                        continue;
                    }
                    $result = $this->parseSegment($segment);
                    if (is_string($result)) {
                        $errors[] = "Line {$lineNo}: {$result}";
                        $lineHadError = true;
                    } else {
                        array_push($chapters, ...$result);
                    }
                }

                if (empty($chapters) && ! $lineHadError) {
                    $errors[] = "Line {$lineNo}: Day {$dayNo} has no readings.";
                }
                $days[] = ['day' => count($days) + 1, 'chapters' => $chapters];
            } else {
                $errors[] = "Line {$lineNo}: could not understand \"{$line}\".";
            }
        }

        if (! $name) {
            $errors[] = 'Missing "Name:" line.';
        }
        if (empty($days)) {
            $errors[] = 'No "Day N:" lines found.';
        }

        return compact('name', 'description', 'days', 'errors');
    }

    /**
     * "Matthew 1-3", "Psalm 119", "Jude" => list of chapters, or an error string.
     *
     * @return array<int,array{book_id:int,chapter:int}>|string
     */
    private function parseSegment(string $segment)
    {
        if (! preg_match('/^(.+?)(?:\s+(\d+)(?:\s*[-–—]\s*(\d+))?)?$/u', $segment, $m)) {
            return "could not read \"{$segment}\".";
        }

        $book = $this->resolveBook($m[1]);
        if (! $book) {
            return 'unknown book "'.trim($m[1]).'".';
        }

        $max = $this->chapterCounts[$book->id] ?? 0;
        $start = isset($m[2]) && $m[2] !== '' ? (int) $m[2] : 1;
        $end = isset($m[3]) && $m[3] !== '' ? (int) $m[3] : (isset($m[2]) && $m[2] !== '' ? $start : $max);

        if ($start < 1 || $end < $start || $end > $max) {
            return "{$book->name} {$start}-{$end} is out of range ({$book->name} has {$max} chapters).";
        }

        return array_map(
            fn ($n) => ['book_id' => $book->id, 'chapter' => $n],
            range($start, $end)
        );
    }

    private function resolveBook(string $raw): ?Book
    {
        $key = $this->normalize($raw);

        if (isset($this->books[$key])) {
            return $this->books[$key];
        }
        if (isset(self::ALIASES[$key], $this->books[self::ALIASES[$key]])) {
            return $this->books[self::ALIASES[$key]];
        }

        // Numbered books: "1 Cor", "1st John", "I Peter"
        if (preg_match('/^(?:(1|i|first|1st)|(2|ii|second|2nd)|(3|iii|third|3rd))\s*(.+)$/', $key, $m)) {
            $n = $m[1] !== '' ? 1 : ($m[2] !== '' ? 2 : 3);
            $rest = self::ORDINAL_BOOKS[$m[4]] ?? $m[4];

            return $this->books["{$n} {$rest}"] ?? null;
        }

        return null;
    }

    private function normalize(string $s): string
    {
        return preg_replace('/\s+/', ' ', strtolower(trim(str_replace('.', '', $s))));
    }
}
