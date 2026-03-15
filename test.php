<?php
$files = array_merge(
    glob("resources/views/**/*.blade.php"),
    glob("resources/views/**/**/*.blade.php"),
    glob("resources/views/*.blade.php"),
    glob("resources/js/Pages/**/*.vue"),
    glob("resources/js/Pages/**/**/*.vue"),
    glob("resources/js/Pages/*.vue"),
    glob("resources/js/Components/*.vue")
);

foreach ($files as $f) {
    if (!is_file($f)) continue;
    $content = file_get_contents($f);
    $original = $content;
    
    // Replace ${{ X }} with {{ X }} IQD
    $content = preg_replace("/\\$\\{\\{([\s\S]*?)\\}\\}/", "{{$1}} IQD", $content);
    
    // Replace $X.XX with X.XX IQD
    $content = preg_replace("/\\$([0-9]+\\.?[0-9]*)/", "$1 IQD", $content);

    if ($content !== $original) {
        file_put_contents($f, $content);
        echo "Updated: " . $f . PHP_EOL;
    }
}

