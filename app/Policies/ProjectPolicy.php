<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ProjectRole;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    /** Any authenticated user may view projects they belong to or own. */
    public function view(User $user, Project $project): Response
    {
        return $user->isAuthenticated()
            && ($user->isOwnerOf($project) || $project->members()->wherePivot('user_id', $user->getKey())->exists())
                ? Response::allow()
                : Response::deny('شما به این پروژه دسترسی ندارد.');
    }

    /** Owners and managers (or users with the project.manage permission) may mutate. */
    public function manage(User $user, Project $project): Response
    {
        if ($user->hasPermissionTo('project.manage')) {
            return Response::allow();
        }

        $role = $project->memberRole($user->getKey());

        return $role !== null && $role->canManage()
            ? Response::allow()
            : Response::deny('شما مجوز مدیریت این پروژه را ندارید.');
    }

    public function create(User $user): Response
    {
        return $user->isAuthenticated()
            ? Response::allow()
            : Response::deny('برای ایجاد پروژه باید وارد شوید.');
    }

    public function update(User $user, Project $project): Response
    {
        return $this->manage($user, $project);
    }

    public function delete(User $user, Project $project): Response
    {
        return $this->manage($user, $project);
    }

    public function manageMembers(User $user, Project $project): Response
    {
        return $this->manage($user, $project);
    }

    public function role(User $user, Project $project): ?ProjectRole
    {
        return $project->memberRole($user->getKey());
    }
}
