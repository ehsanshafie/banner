<?php

declare(strict_types=1);

namespace App\Support\Search;

use Illuminate\Support\Facades\Http;

/**
 * Produces deterministic, offline-capable embeddings for semantic search.
 *
 * Production deployments replace embed() with a call to a real embedding
 * model (OpenAI / local model) and persist the vectors to a vector column
 * via Laravel 13 vector search. The deterministic hash-based vector keeps
 * the demo runnable without external credentials while preserving the exact
 * contract (fixed-size float array) the vector index expects.
 */
class EmbeddingGenerator
{
    public const DIMENSIONS = 256;

    /**
     * @return array<int, float>
     */
    public function embed(string $text): array
    {
        if (config('services.embedding.driver') === 'remote') {
            $vector = $this->embedRemotely($text);

            if ($vector !== null) {
                return $vector;
            }
        }

        return $this->embedLocally($text);
    }

    /**
     * @return array<int, float>|null
     */
    private function embedRemotely(string $text): ?array
    {
        try {
            $response = Http::timeout(5)
                ->post(config('services.embedding.url'), [
                    'model' => config('services.embedding.model'),
                    'input' => $text,
                ]);

            if ($response->successful()) {
                $vector = $response->json('data.0.embedding');

                return is_array($vector) ? array_map('floatval', $vector) : null;
            }
        } catch (\Throwable) {
            // Fall through to the local embedding.
        }

        return null;
    }

    /**
     * Deterministic token-hash embedding with L2 normalisation.
     *
     * @return array<int, float>
     */
    private function embedLocally(string $text): array
    {
        $vector = array_fill(0, self::DIMENSIONS, 0.0);

        foreach ($this->tokenize($text) as $token) {
            $index = $this->hashIndex($token);
            $vector[$index] += 1.0;

            // Secondary hash for position tolerance
            $vector[$this->hashIndex($token.':2')] += 0.5;
        }

        $norm = sqrt(array_sum(array_map(fn ($v) => $v * $v, $vector)));

        if ($norm > 0) {
            foreach ($vector as $i => $v) {
                $vector[$i] = $v / $norm;
            }
        }

        return $vector;
    }

    /**
     * @return list<string>
     */
    private function tokenize(string $text): array
    {
        $text = mb_strtolower(trim($text), 'UTF-8');

        $words = preg_split('/[\s.,;:!?،؛«»()\[\]{}\-—\/\\\\]+/u', $text) ?: [];

        $tokens = [];

        foreach ($words as $word) {
            $word = trim($word);

            if ($word !== '') {
                $tokens[] = $word;
            }

            // Character bigrams help Persian stemming (no whitespace between chars)
            if (mb_strlen($word) > 2) {
                for ($i = 0; $i < mb_strlen($word) - 1; $i++) {
                    $tokens[] = mb_substr($word, $i, 2, 'UTF-8');
                }
            }
        }

        return $tokens;
    }

    private function hashIndex(string $token): int
    {
        return (int) (abs(crc32($token)) % self::DIMENSIONS);
    }
}
