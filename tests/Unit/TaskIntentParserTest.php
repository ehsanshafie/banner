<?php

declare(strict_types=1);

use App\Enums\TaskPriority;
use App\Support\Nlp\TaskIntentParser;

uses(\Tests\TestCase::class);

describe('TaskIntentParser', function () {
    it('extracts a plain title', function () {
        $intent = (new TaskIntentParser)->parse('تدوین مستندات API');

        expect($intent->title)->toBe('تدوین مستندات API')
            ->and($intent->priority)->toBeNull()
            ->and($intent->dueDate)->toBeNull()
            ->and($intent->warnings)->toBeEmpty();
    });

    it('extracts tomorrow as the due date', function () {
        $intent = (new TaskIntentParser)->parse('فردا جلسه با تیم بازاریابی');

        expect($intent->title)->toBe('جلسه با تیم بازاریابی')
            ->and($intent->dueDate)->not->toBeNull()
            ->and($intent->dueDate->format('Y-m-d'))->toBe(now()->addDay()->toDateString());
    });

    it('extracts critical priority keywords', function () {
        $intent = (new TaskIntentParser)->parse('اجرای فوریت‌های بحرانی — فوق‌أولویت');

        expect($intent->priority)->toBe(TaskPriority::Critical);
    });

    it('extracts ISO dates', function () {
        $intent = (new TaskIntentParser)->parse('ارسال تقاضا تا 2026-03-15');

        expect($intent->dueDate?->format('Y-m-d'))->toBe('2026-03-15');
    });

    it('keeps the original text when the title is empty after stripping', function () {
        $intent = (new TaskIntentParser)->parse('فردا');

        expect($intent->title)->toBe('فردا')
            ->and($intent->dueDate)->not->toBeNull();
    });

    it('rejects empty input', function () {
        expect(fn () => (new TaskIntentParser)->parse('   '))->toThrow(\RuntimeException::class);
    });
});
