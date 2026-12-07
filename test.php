<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "PHP is working...<br>";

require __DIR__.'/vendor/autoload.php';

try {
    $app = require_once __DIR__.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    echo "Laravel booted successfully!<br>";
    
    // Test DB connection
    \DB::connection()->getPdo();
    echo "Database connected successfully!<br>";
    
    // Run migrations and print output
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);
    echo "Migrations output:<br><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre>";
    
} catch (\Throwable $e) {
    echo "<h3 style='color:red;'>ERROR CAUGHT:</h3>";
    echo "<p style='color:red;'>" . $e->getMessage() . "</p>";
    echo "<p>File: " . $e->getFile() . " on line " . $e->getLine() . "</p>";
}