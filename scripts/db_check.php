<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo 'env=' . app()->environment() . PHP_EOL;
echo 'default=' . config('database.default') . PHP_EOL;
echo 'mysql.database=' . config('database.connections.mysql.database') . PHP_EOL;

echo 'users=' . App\Models\User::count() . PHP_EOL;
echo 'club=' . App\Models\Club::count() . PHP_EOL;
echo 'peserta=' . App\Models\PesertaDidik::count() . PHP_EOL;
echo 'kta_log=' . App\Models\KtaLog::count() . PHP_EOL;
echo 'kta_templates=' . App\Models\KtaTemplate::count() . PHP_EOL;

