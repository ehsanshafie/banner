<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Define the base URL for the application (for Livewire full-page tests).
     */
    protected function setUp(): void
    {
        parent::setUp();
    }
}
