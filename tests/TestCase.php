<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Cache;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Ensure cache (Redis) is clear before every test run,
        // to prevent test state from bleeding into each other when using a persistent cache store.
        Cache::flush();
    }
}
