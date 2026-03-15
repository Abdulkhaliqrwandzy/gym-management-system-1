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
    
    // Quick regex to match $ followed directly by {{
    $content = preg_replace("/\\$\\s*\\{\\{/", "{{", $content);
    // Replace the end }} with }} IQD but wait, I cant just replace the start and end because there are multi-line and it is hard.
    
    // Instead string replace the start and we can use a callback to append IQD
    $content = preg_replace_callback(
        "/\\$\\s*(\\{\\{.*?\\}\\})/s",
        function($matches) {
            return $matches[1] . " IQD";
        },
        $content
    );
    
    $content = preg_replace_callback(
        "/\\$\\s*([0-9]+(?:\\.[0-9]+)?)/s",
        function($matches) {
            return $matches[1] . " IQD";
        },
        $content
    );

    if ($content !== $original) {
        file_put_contents($f, $content);
        echo "Updated: " . $f . PHP_EOL;
    }
}
echo "Done";

