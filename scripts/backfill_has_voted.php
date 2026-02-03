<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$countBefore = DB::table('voters')->where('has_voted',1)->count();
$affected = DB::table('voters')->where('status','voted')->update(['has_voted' => 1]);
$countAfter = DB::table('voters')->where('has_voted',1)->count();

echo "Updated rows: {$affected}\n";
echo "has_voted before: {$countBefore}, after: {$countAfter}\n";
