<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Member;

$members = Member::all();
$output = [];
foreach ($members as $m) {
    $storagePath = storage_path('app/public/members/' . ($m->profile_image ?? ''));
    $publicPath = public_path('storage/members/' . ($m->profile_image ?? ''));
    $output[] = [
        'id' => $m->id,
        'name' => $m->full_name ?? ($m->first_name . ' ' . $m->last_name),
        'profile_image' => $m->profile_image,
        'storage_exists' => file_exists($storagePath),
        'public_exists' => file_exists($publicPath),
        'asset_url' => $m->profile_image ? asset('storage/members/' . $m->profile_image) : null
    ];
}

echo json_encode($output, JSON_PRETTY_PRINT), PHP_EOL;
