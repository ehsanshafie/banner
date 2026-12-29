<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPermissions();

        $alice = User::factory()->create([
            'name' => 'الیس رضایی',
            'email' => 'alice@banner.test',
            'password' => Hash::make('password'),
        ]);
        $bob = User::factory()->create([
            'name' => 'بابک احمدی',
            'email' => 'bob@banner.test',
            'password' => Hash::make('password'),
        ]);
        $carol = User::factory()->create([
            'name' => 'کارول ممزی',
            'email' => 'carol@banner.test',
            'password' => Hash::make('password'),
        ]);

        $alice->assignRole('owner');
        $bob->assignRole('manager');
        $carol->assignRole('member');

        $project = Project::create([
            'name' => 'پلتفرم انه‌رن',
            'description' => 'طراحی و توسعه پلتفرم انه‌رن نسل جدید با تمرکز بر سرعت و تجربه کاربری.',
            'owner_id' => $alice->getKey(),
            'status' => ProjectStatus::Active,
            'start_date' => now()->subMonths(2),
            'due_date' => now()->addMonths(2),
        ]);

        ProjectMember::create([
            'project_id' => $project->getKey(),
            'user_id' => $bob->getKey(),
            'role' => ProjectRole::Manager,
        ]);
        ProjectMember::create([
            'project_id' => $project->getKey(),
            'user_id' => $carol->getKey(),
            'role' => ProjectRole::Member,
        ]);

        Project::create([
            'name' => 'وکالت مارکتینگ',
            'description' => 'واحد بازاریابی و تبلیغات — برنامه فصلی چیست.',
            'owner_id' => $alice->getKey(),
            'status' => ProjectStatus::Planning,
            'start_date' => now(),
            'due_date' => now()->addMonths(4),
        ]);

        $this->seedTasks($project, $alice, $bob, $carol);
        $this->seedTodos($alice, $bob);
    }

    private function seedPermissions(): void
    {
        $permissions = ['project.view', 'project.manage', 'task.assign', 'task.update-status'];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web'], ['name' => $permission]);
        }

        foreach (['owner', 'manager', 'member'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $owner = Role::findByName('owner');
        $manager = Role::findByName('manager');

        $owner->givePermissionTo(['project.view', 'project.manage', 'task.assign', 'task.update-status']);
        $manager->givePermissionTo(['project.view', 'task.assign', 'task.update-status']);
        Role::findByName('member')->givePermissionTo('project.view');
    }

    private function seedTasks(Project $project, User $alice, User $bob, User $carol): void
    {
        $tasks = [
            ['طراحی صفحات اصلی', TaskStatus::InProgress, TaskPriority::High, $alice, 5],
            ['اجرای API پروژه', TaskStatus::Todo, TaskPriority::Critical, $bob, 12],
            ['بررسی امنیت', TaskStatus::Review, TaskPriority::High, $carol, 4],
            ['تدوین مستندات', TaskStatus::Todo, TaskPriority::Low, null, 3],
            ['اتصال تسویه‌حساب', TaskStatus::Done, TaskPriority::Medium, $bob, 8],
        ];

        $position = 0;
        foreach ($tasks as [$title, $status, $priority, $assignee, $hours]) {
            $task = Task::create([
                'project_id' => $project->getKey(),
                'title' => $title,
                'description' => 'توضیحات وظیفه «'.$title.'» در دمو.',
                'status' => $status,
                'priority' => $priority,
                'assignee_id' => $assignee?->getKey(),
                'due_date' => now()->addDays($position - 2),
                'position' => $position++,
                'estimated_hours' => $hours,
                'actual_hours' => 0,
                'completed_at' => $status === TaskStatus::Done ? now() : null,
            ]);

            if ($position % 2 === 1) {
                $task->subtasks()->createMany([
                    ['title' => 'تجزیه الگو', 'is_done' => true, 'position' => 0],
                    ['title' => 'تهیه mockup', 'is_done' => true, 'position' => 1],
                    ['title' => 'بررسی نهایی', 'is_done' => false, 'position' => 2],
                ]);

                TaskComment::create([
                    'task_id' => $task->getKey(),
                    'user_id' => $alice->getKey(),
                    'body' => 'پیشرفت خوبی داریم؛ تحت نظر دارم.',
                ]);
            }
        }

        // A task due tomorrow — for reminder demo
        Task::create([
            'project_id' => $project->getKey(),
            'title' => 'جلسه تیم بازاریابی',
            'status' => TaskStatus::Todo,
            'priority' => TaskPriority::High,
            'assignee_id' => $alice->getKey(),
            'due_date' => now()->addDay()->toDateString(),
            'position' => 99,
        ]);
    }

    private function seedTodos(User $alice, User $bob): void
    {
        Todo::create([
            'user_id' => $alice->getKey(),
            'title' => 'تمرین والج‌بوک Livewire 4',
            'is_done' => false,
            'due_at' => now()->addDays(2),
        ]);

        Todo::create([
            'user_id' => $alice->getKey(),
            'title' => 'پیگیری با مدیر پروژه',
            'is_done' => true,
        ]);

        Todo::create([
            'user_id' => $bob->getKey(),
            'title' => 'ارائه نهایی طراحی',
            'is_done' => false,
            'due_at' => now()->subDay(),
        ]);
    }
}
