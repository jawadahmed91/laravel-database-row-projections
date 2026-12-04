<?php

declare(strict_types=1);

namespace LaravelExamples\DatabaseRowProjections;

use DateTimeInterface;
use Illuminate\Database\ConnectionInterface;

final class DaySales
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function total(int $shop, DateTimeInterface $from, DateTimeInterface $to): int
    {
        return (int) $this->db->table('sales')->where('shop_id', $shop)
            ->where('recorded_at', '>=', $from)->where('recorded_at', '<', $to)->sum('amount_minor');
    }
}
