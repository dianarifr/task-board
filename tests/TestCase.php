<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Guard tests against running migrations on a non-SQLite connection.
     */
    protected function setUpTraits()
    {
        $connection = config('database.default');

        if ($connection !== 'sqlite') {
            throw new RuntimeException(
                "Tests must run on SQLite, connection [{$connection}] is configured. "
                .'Run `php artisan config:clear` before testing.'
            );
        }

        $database = config('database.connections.sqlite.database');

        if ($database !== ':memory:') {
            throw new RuntimeException(
                'Tests must use the in-memory SQLite database, got ['.$database.'].'
            );
        }

        parent::setUpTraits();
    }
}
