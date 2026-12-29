<?php

declare(strict_types=1);

namespace App\Support\Nlp;

use App\Data\Dto\TaskIntent;
use App\Enums\TaskPriority;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Carbon;
use RuntimeException;
use Throwable;

/**
 * Lightweight, dependency-free intent parser for Persian natural language
 * task input ("AI Agents as Interface" trend: natural language → structured
 * action, with full transparency about what was understood).
 *
 * The parser is intentionally deterministic & explainable (a core principle
 * of agentic UX): every extraction decision appends a human-readable warning
 * when it is uncertain, so the UI can show the user exactly what the system
 * understood and let them correct it.
 */
class TaskIntentParser
{
    /** Relative day keywords → day offset. */
    private const RELATIVE_DAYS = [
        'امروز' => 0,
        'فردا' => 1,
        'دیروز' => -1,
        'پس‌ازفردا' => 2,
    ];

    /** Priority keyword → enum, ordered by weight (first match wins). */
    private const PRIORITY_KEYWORDS = [
        TaskPriority::Critical->value => ['فوق‌أولویت', 'فوق اولویت', 'critical', 'عاجل', 'فوری'],
        TaskPriority::High->value => ['بالا', 'high', 'اهم', 'اهمیت'],
        TaskPriority::Low->value => ['کم', 'low', 'تكمیل'],
    ];

    public function parse(string $input, DateTimeZone|string|null $timezone = null): TaskIntent
    {
        $text = trim($input);

        if ($text === '') {
            throw new RuntimeException('متن ورودی خالی است.');
        }

        $warnings = [];
        $tz = $timezone instanceof DateTimeZone ? $timezone : new DateTimeZone('Asia/Tehran');

        [$title, $remaining] = $this->stripDueClause($text);
        $priority = $this->extractPriority($remaining, $warnings);
        $due = $this->extractDueDate($text, $tz, $warnings);

        if ($title === '') {
            $title = $text;
        }

        $title = $this->cleanupTitle($title);

        if (mb_strlen($title) > 200) {
            $warnings[] = 'عنوان بسیار طولانی است و پس از ۲۰۰ کاراکتر قطع شد.';
            $title = mb_substr($title, 0, 200);
        }

        return new TaskIntent(
            title: $title,
            priority: $priority,
            dueDate: $due,
            warnings: $warnings,
        );
    }

    /** Removes "فردا / امروز / ساعت ۴ بعدازظهر ..." prefixes and returns [title, remainder]. */
    private function stripDueClause(string $text): array
    {
        $title = $text;

        $patterns = [
            '/^(\bفردا\b|\bامروز\b|\bدیروز\b|\bپس‌ازفردا\b)\s*/u',
            '/^(\bs ساعت\b|\bساعت\b|\bالان\b|\bحالا\b)\s*/u',
            '/^\b( برای| تا | تا )/u',
        ];

        foreach ($patterns as $pattern) {
            $title = preg_replace($pattern, '', $title) ?? $title;
        }

        $title = preg_replace('/\s+/u', ' ', trim($title));

        return [$title === '' ? $text : $title, $title];
    }

    private function extractPriority(string $text, array &$warnings): ?TaskPriority
    {
        $lower = mb_strtolower($text, 'UTF-8');

        foreach (self::PRIORITY_KEYWORDS as $priority => $keywords) {
            foreach ($keywords as $keyword) {
                if (mb_str_contains($lower, $keyword, 'UTF-8')) {
                    return TaskPriority::fromValue($priority);
                }
            }
        }

        return null;
    }

    private function extractDueDate(string $text, DateTimeZone $tz, array &$warnings): ?DateTimeImmutable
    {
        $lower = mb_strtolower($text, 'UTF-8');

        try {
            foreach (self::RELATIVE_DAYS as $keyword => $offset) {
                if (mb_str_contains($lower, $keyword, 'UTF-8')) {
                    return Carbon::now($tz)->addDays($offset)->startOfDay()->toDateTimeImmutable();
                }
            }
        } catch (Throwable) {
            $warnings[] = 'تفسیر تاریخ ناشناخته بود؛ موعد مقرر تنظیم نشد.';

            return null;
        }

        // ISO date, e.g. 2026-01-15
        if (preg_match('/\b(\d{4})-(\d{1,2})-(\d{1,2})\b/', $text, $m) === 1) {
            try {
                return Carbon::createFromFormat('Y-m-d', $m[1].'-'.$m[2].'-'.$m[3], $tz)
                    ->startOfDay()
                    ->toDateTimeImmutable();
            } catch (Throwable) {
                $warnings[] = 'تاریخ معتبر شناسایی نشد.';
            }
        }

        return null;
    }

    private function cleanupTitle(string $title): string
    {
        $title = trim($title);
        $title = preg_replace('/[.\s]+$/u', '', $title) ?? $title;
        $title = preg_replace('/^[.\s]+/u', '', $title) ?? $title;

        return $title;
    }
}
