<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = \Illuminate\Http\Request::capture());

use App\Models\Document;

$doc = Document::find(12);
if ($doc) {
    $doc->load('parts');
    echo "=== IMAGE PARTS ===\n";
    foreach ($doc->parts as $part) {
        if (in_array($part->part_name, ['kop_left', 'kop_right'])) {
            echo $part->part_name . ": [" . trim($part->content) . "]\n";
        }
    }
    
    echo "\n=== SIGNATURE PARTS ===\n";
    foreach ($doc->parts as $part) {
        if (in_array($part->part_name, ['footer_jabatan_kanan', 'footer_nama_kanan'])) {
            echo $part->part_name . ": [" . trim($part->content) . "]\n";
        }
    }
}
