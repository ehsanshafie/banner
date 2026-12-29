<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TodoPolicy
{
    public function view(User $user, Todo $todo): Response
    {
        return (int) $todo->user_id === $user->getKey()
            ? Response::allow()
            : Response::deny();
    }

    public function update(User $user, Todo $todo): Response
    {
        return $this->view($user, $todo);
    }

    public function delete(User $user, Todo $todo): Response
    {
        return $this->view($user, $todo);
    }
}
