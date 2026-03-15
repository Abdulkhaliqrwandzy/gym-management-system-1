<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$courses = \App\Models\Course::orderBy('created_at', 'desc')->limit(5)->get(['id', 'name', 'price_per_session', 'created_at']);
foreach ($courses as $course) {
    echo "ID: {$course->id}, Name: {$course->name}, Price: {$course->price_per_session}\n";
}
