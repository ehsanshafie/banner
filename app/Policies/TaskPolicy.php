<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /** Visibility is delegated to the parent project's membership. */
    public function view(User $user, Task $task): Response
    {
        return app(ProjectPolicy::class)->view($user, $task->project);
    }

    /** Assign tasks to users — managers, owners, or explicit permission. */
    public function assign(User $user, Task $task): Response
    {
        if ($user->hasPermissionTo('task.assign')) {
            return Response::allow();
        }

        $role = $task->project->memberRole($user->getKey());

        return $role !== null && $role->canAssign()
            ? Response::allow()
            : Response::deny('شما مجوز تخصیص وظیفه را ندارید.');
    }

    /** Change status / edit task content — managers/owners or task.update-status. */
    public function updateStatus(User $user, Task $task): Response
    {
        if ($user->hasPermissionTo('task.update-status')) {
            return Response::allow();
        }

        $role = $task->project->memberRole($user->getKey());

        return $role !== null && $role->canManage()
            ? Response::allow()
            : Response::deny('شما مجوز تغییر وضعیت وظیفه را ندارید.');
    }

    public function update(User $user, Task $task): Response
    {
        return $this->updateStatus($user, $task);
    }

    public function delete(User $user, Task $task): Response
    {
        return $this->updateStatus($user, $task);
    }

    public function comment(User $user, Task $task): Response
    {
        return app(ProjectPolicy::class)->view($user, $task->project);
    }
}
