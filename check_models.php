<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Models loaded successfully!\n";
echo "User model: " . get_class(new App\Models\User()) . "\n";
echo "Student model: " . get_class(new App\Models\Student()) . "\n";
echo "ClassRoom model: " . get_class(new App\Models\ClassRoom()) . "\n";