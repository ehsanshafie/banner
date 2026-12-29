<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Resources\TaskResource;
use App\Support\Search\TaskSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Semantic task search — JSON:API style endpoint.
 */
class SearchController extends Controller
{
    public function tasks(Request $request, TaskSearchService $search): JsonResponse
    {
        $request->validate([
            'q' => ['required', 'string', 'max:500'],
            'status' => ['nullable', 'in:todo,in_progress,review,done'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $status = $request->input('status') ? TaskStatus::fromValue($request->input('status')) : null;

        $results = $search->search(
            $request->input('q'),
            (int) $request->input('limit', 20),
            $status
        );

        return response()->json([
            'data' => $results->map(fn (array $r) => (new TaskResource($r['task']))->resolve())->values(),
            'meta' => ['scores' => $results->map(fn (array $r) => round((float) $r['score'], 3))->values()],
        ]);
    }
}
