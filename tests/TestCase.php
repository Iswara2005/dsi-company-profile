<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tampilan tidak bergantung pada hasil build Vite (public/build atau public/hot).
        $this->withoutVite();
    }
}
