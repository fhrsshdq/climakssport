<?php
$dir = __DIR__ . '/database/migrations';
foreach (glob("$dir/*.php") as $file) {
    $content = file_get_contents($file);
    $content = preg_replace('/\}\);\s*\}\);\s*\}/s', "});\n    }", $content);
    file_put_contents($file, $content);
}
echo "Fixed migrations.\n";
