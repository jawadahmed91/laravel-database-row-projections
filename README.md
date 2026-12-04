# Use SQL aggregates for daily totals without loading each row

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer. Enable PDO SQLite to run this repository's standalone tests.
2. Copy `DaySales.php` to `app/Services/DaySales.php`. Change its namespace to `App\Services` and import `App\Services\DaySales` wherever you use it.
3. Create or adapt a sales table with indexed `shop_id` and `recorded_at` and integer `amount_minor`. Use a consistent currency for each aggregation or add a currency filter.
4. In the report controller, authorize the shop and calculate UTC boundaries before calling `total()`.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $amount = app(DaySales::class)->total(
       $shop->id, new DateTimeImmutable('2026-01-01 UTC'), new DateTimeImmutable('2026-01-02 UTC'),
   );
   ~~~

6. Insert a record exactly at the next day's boundary and verify it appears only in the next day's total. Copy `DaySalesTest.php` to `tests/Unit/DaySalesTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=DaySalesTest`.

[Laravel documentation](https://laravel.com/docs/13.x/queries)
