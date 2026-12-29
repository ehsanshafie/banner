<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Embedding service (semantic search)
    |--------------------------------------------------------------------------
    | driver: "local" uses the deterministic offline embedding generator;
    | "remote" calls a hosted embedding model (e.g. OpenAI-compatible).
    */

    'embedding' => [
        'driver' => env('EMBEDDING_DRIVER', 'local'),
        'url' => env('EMBEDDING_URL'),
        'model' => env('EMBEDDING_MODEL', 'text-embedding-3-small'),
    ],

];
