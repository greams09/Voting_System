<?php
// Script to dump candidate id, fullname and photo column for debugging
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$candidates = App\Models\Candidate::all();
foreach ($candidates as $c) {
    echo $c->id . "\t" . $c->fullname . "\t" . ($c->photo ?? 'NULL') . "\n";
}
