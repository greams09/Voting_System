<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$voters = DB::table('voters')->select('id','voter_id','fullname','status','has_voted')->limit(200)->get();

foreach($voters as $v){
    echo json_encode($v) . "\n";
}

if(count($voters)==0) echo "No voters\n";
