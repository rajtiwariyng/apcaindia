<?php

namespace Tests;

use Dotenv\Dotenv;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Point the mysql connection at the local legacy database configured in .env.
     *
     * phpunit.xml overrides DB_DATABASE with SQLite ":memory:", so the real DB_* values are read
     * from the .env file directly. Tests that write wrap their work in a transaction and roll it
     * back (all legacy tables are InnoDB). Set TEST_MYSQL_DATABASE to use a different database.
     */
    protected function useLocalMysqlDatabase(): void
    {
        $file = base_path('.env');
        $env = is_file($file) ? Dotenv::parse((string) file_get_contents($file)) : [];

        config([
            'database.default' => 'mysql',
            'database.connections.mysql.host' => $env['DB_HOST'] ?? '127.0.0.1',
            'database.connections.mysql.port' => $env['DB_PORT'] ?? '3306',
            'database.connections.mysql.database' => env('TEST_MYSQL_DATABASE') ?: ($env['DB_DATABASE'] ?? 'apcaindia'),
            'database.connections.mysql.username' => $env['DB_USERNAME'] ?? 'root',
            'database.connections.mysql.password' => $env['DB_PASSWORD'] ?? '',
        ]);
    }
}
