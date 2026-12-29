<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ProjectRole;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->validate('status', ['nullable', 'string', 'in:planning,active,completed,cancelled']);

        /** @var User $user */
        $user = $request->user();

        $projects = Project::query()
            ->forUser($user)
            ->filterByStatus($status)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('projects.index', compact('projects'));
    }

    public function show(Request $request, Project $project): View
    {
        $this->authorize('view', $project);

        return view('projects.show', [
            'project' => $project->load(['owner', 'members.user']),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['owner_id'] = $request->user()->getKey();

        $project = Project::create($data);

        $this->syncMembers($project, $request->input('member_ids', []), ProjectRole::Manager);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'پروژه با موفقیت ایجاد شد.');
    }

    public function update(StoreProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('manage', $project);

        $data = $request->validated();
        unset($data['member_ids']);

        $project->update($data);
        $this->syncMembers($project, $request->input('member_ids', []));

        return redirect()
            ->back()
            ->with('success', 'پروژه با موفقیت به‌روز شد.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'پروژه حذف شد.');
    }

    private function syncMembers(Project $project, array $memberIds, ?ProjectRole $defaultRole = null): void
    {
        $current = $project->members()->pluck('user_id')->all();

        foreach (array_diff($current, array_map('intval', $memberIds)) as $userId) {
            $project->members()->detach($userId);
        }

        foreach (array_map('intval', $memberIds) as $userId) {
            if (! in_array($userId, $current, true)) {
                $project->members()->attach($userId, ['role' => ($defaultRole ?? ProjectRole::Member)->value]);
            }
        }
    }
}
