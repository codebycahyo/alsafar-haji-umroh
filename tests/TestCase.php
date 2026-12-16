<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDO;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected static bool $testDbBootstrapped = false;

    protected function setUpTraits()
    {
        $this->ensureTestingDatabasePrepared();

        return parent::setUpTraits();
    }

    private function ensureTestingDatabasePrepared(): void
    {
        $conn = config('database.connections.mysql');
        $dbName = (string) ($conn['database'] ?? '');

        if ($dbName === '' || $dbName === 'db_haji_umroh') {
            throw new RuntimeException('DILARANG menjalankan pengujian otomatis pada database utama db_haji_umroh.');
        }

        if (static::$testDbBootstrapped) {
            return;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;charset=utf8mb4',
            $conn['host'] ?? '127.0.0.1',
            $conn['port'] ?? '3306'
        );

        $pdo = new PDO($dsn, (string) ($conn['username'] ?? 'root'), (string) ($conn['password'] ?? ''));
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $safeDb = str_replace('`', '``', $dbName);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        DB::purge('mysql');

        if (! Schema::hasTable('jamaah')) {
            DB::unprepared((string) file_get_contents(database_path('sql/db_haji_umroh.sql')));
        }

        Artisan::call('migrate', ['--force' => true]);

        static::$testDbBootstrapped = true;
    }
}
