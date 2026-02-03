<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Candidate;

$candidates = Candidate::all();
$output = [];
foreach ($candidates as $c) {
    $storagePath = storage_path('app/public/candidates/' . $c->photo);
    $publicPath = public_path('storage/candidates/' . $c->photo);
    $output[] = [
        'id' => $c->id,
        'fullname' => $c->fullname,
        'photo' => $c->photo,
        'storage_exists' => file_exists($storagePath),
        'public_exists' => file_exists($publicPath),
        'photo_url' => $c->photo_url
    ];
}

echo json_encode($output, JSON_PRETTY_PRINT), PHP_EOL;
