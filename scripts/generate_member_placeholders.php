<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Member;

$base = 'iVBORw0KGgoAAAANSUhEUgAAAAoAAAAKCAYAAACNMs+9AAAAK0lEQVQoU2NkYGBgYGBg+M+ABYwMDAwM/4HkYGBgYGBgYGBgYAAAw0gHn7cVnQAAAABJRU5ErkJggg==';

if (!file_exists(storage_path('app/public/members'))) {
    @mkdir(storage_path('app/public/members'), 0755, true);
}

$created = 0;
foreach (Member::all() as $m) {
    if ($m->profile_image) {
        $path = storage_path('app/public/members/' . $m->profile_image);
        if (!file_exists($path)) {
            @file_put_contents($path, base64_decode($base));
            if (file_exists($path)) {
                echo "Created: {$path}\n";
                $created++;
            } else {
                echo "Failed to create: {$path}\n";
            }
        } else {
            echo "Exists: {$path}\n";
        }
    }
}

if ($created === 0) {
    echo "No new placeholder files created.\n";
} else {
    echo "Created {$created} placeholder files.\n";
}

echo "Done.\n";
