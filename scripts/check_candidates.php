<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Candidate;
$candidates = Candidate::select('id','fullname','photo')->get();
$out = [];
foreach ($candidates as $c) {
    $out[] = [
        'id' => $c->id,
        'fullname' => $c->fullname,
        'photo' => $c->photo,
        'file_exists' => file_exists(__DIR__ . '/../storage/app/public/candidates/' . ($c->photo ?? ''))
    ];
}
echo json_encode($out, JSON_PRETTY_PRINT);
