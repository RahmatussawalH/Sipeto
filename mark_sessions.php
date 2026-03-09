<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

try {
    // Mark sessions migration as completed
    DB::table('migrations')->insert([
        'migration' => '2026_03_06_172315_create_sessions_table',
        'batch' => 1,
    ]);
    echo "Sessions migration marked as completed!\n";
} catch (Exception $e) {
    echo "Migration already marked or error: " . $e->getMessage() . "\n";
}
