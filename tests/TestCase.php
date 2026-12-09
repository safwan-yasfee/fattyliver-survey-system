<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        $config = $app->make('config');

        if (
            ! $app->environment('testing') ||
            $config->get('database.default') !== 'sqlite' ||
            $config->get('database.connections.sqlite.database') !== ':memory:' ||
            ! empty($config->get('database.connections.sqlite.url'))
        ) {
            throw new RuntimeException(
                'Unsafe testing environment. Tests must use an isolated SQLite in-memory database.'
            );
        }

        $connection = $app->make('db')->connection();

        if (
            $connection->getDriverName() !== 'sqlite' ||
            $connection->getDatabaseName() !== ':memory:'
        ) {
            throw new RuntimeException(
                'Unsafe database connection detected. Testing stopped.'
            );
        }

        return $app;
    }
}