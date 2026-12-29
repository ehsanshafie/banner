<?php

declare(strict_types=1);

use App\Support\Search\EmbeddingGenerator;

uses(\Tests\TestCase::class);

describe('EmbeddingGenerator', function () {
    it('produces fixed-size normalized vectors', function () {
        $vector = (new EmbeddingGenerator)->embed('جلسه با تیم بازاریابی');

        expect($vector)->toHaveCount(EmbeddingGenerator::DIMENSIONS)
            ->and(abs(array_sum($vector)))->toBeLessThan(1e-9);
    });

    it('is deterministic', function () {
        $a = (new EmbeddingGenerator)->embed('وظیفه تست');
        $b = (new EmbeddingGenerator)->embed('وظیفه تست');

        expect($a)->toBe($b);
    });
});
