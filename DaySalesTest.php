<?php

declare(strict_types=1);

namespace LaravelExamples\DatabaseRowProjections\Tests;

use LaravelExamples\DatabaseRowProjections\DaySales;
use DateTimeInterface;
use Illuminate\Database\ConnectionInterface;
use PHPUnit\Framework\TestCase;

final class DaySalesTest extends TestCase
{
    private \Illuminate\Database\Connection $db;

    protected function setUp(): void
    {
        $manager = new \Illuminate\Database\Capsule\Manager();
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db = $manager->getConnection();
        $this->db->getPdo()->exec("CREATE TABLE sales (shop_id INTEGER NOT NULL, recorded_at TEXT NOT NULL, amount_minor INTEGER NOT NULL)");
    }

    public function test_keeps_the_end_boundary_exclusive(): void
    {
        $this->db->table('sales')->insert([
            ['shop_id' => 1, 'recorded_at' => '2026-01-01 00:00:00', 'amount_minor' => 10],
            ['shop_id' => 1, 'recorded_at' => '2026-01-02 00:00:00', 'amount_minor' => 50],
            ['shop_id' => 2, 'recorded_at' => '2026-01-01 00:00:00', 'amount_minor' => 99],
        ]);
        self::assertSame(10, (new DaySales($this->db))->total(1, new \DateTimeImmutable('2026-01-01 UTC'), new \DateTimeImmutable('2026-01-02 UTC')));
    }
}
