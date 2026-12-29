<?php

declare(strict_types=1);

use App\Enums\ProjectRole;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

uses(\Tests\TestCase::class);

describe('Project access control (Spatie + policies)', function () {
    it('allows members to view a project', function () {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->getKey()]);
        $project->members()->attach($member->getKey(), ['role' => ProjectRole::Member->value]);

        $this->actingAs($member);

        $this->assertAuthorized(fn () => $this->authorize('view', $project))->toBeTrue();
    });

    it('denies non-members from viewing', function () {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $project = Project::factory()->create(['owner_id' => $owner->getKey()]);

        $this->actingAs($stranger);

        $this->assertAuthorized(fn () => $this->authorize('view', $project))->toBeFalse();
    });

    it('allows managers to manage and denies plain members', function () {
        $owner = User::factory()->create();
        $manager = User::factory()->create();
        $member = User::factory()->create();

        $project = Project::factory()->create(['owner_id' => $owner->getKey()]);
        $project->members()->attach($manager->getKey(), ['role' => ProjectRole::Manager->value]);
        $project->members()->attach($member->getKey(), ['role' => ProjectRole::Member->value]);

        $this->actingAs($manager);
        $this->assertAuthorized(fn () => $this->authorize('manage', $project))->toBeTrue();

        $this->actingAs($member);
        $this->assertAuthorized(fn () => $this->authorize('manage', $project))->toBeFalse();
    });

    it('task policy follows the parent project membership', function () {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $stranger = User::factory()->create();

        $project = Project::factory()->create(['owner_id' => $owner->getKey()]);
        $project->members()->attach($member->getKey(), ['role' => ProjectRole::Member->value]);
        $task = Task::factory()->create(['project_id' => $project->getKey()]);

        $this->actingAs($member);
        $this->assertAuthorized(fn () => $this->authorize('view', $task))->toBeTrue();

        $this->actingAs($stranger);
        $this->assertAuthorized(fn () => $this->authorize('view', $task))->toBeFalse();
    });
});
