<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$voted = DB::table('voters')->where('has_voted', 1)->select('id','voter_id','fullname','status','has_voted')->limit(50)->get();

echo "Voters with has_voted = 1:\n";
foreach($voted as $v) {
    echo "{$v->id}\t{$v->voter_id}\t{$v->fullname}\tstatus={$v->status}\thas_voted={$v->has_voted}\n";
}

if(count($voted)==0) echo "(none)\n";
