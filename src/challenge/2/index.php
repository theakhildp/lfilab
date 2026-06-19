<?php
// Challenge 2: LFI + Extension Appending - Easy
$page = $_GET['page'] ?? 'home';
$page = ltrim($page, '/');
$primary = "pages/{$page}.php";
$fallback = $page; // no .php appended, resolved relative to webroot (/var/www/html)

ob_start();
$resolved = $primary;
if (file_exists($primary)) {
    include($primary);
} elseif (file_exists($fallback)) {
    $resolved = $fallback;
    include($fallback);
} else {
    echo "<!-- file not found -->";
}
$output = ob_get_clean();

header('Content-Type: application/json');
echo json_encode([
    'challenge' => 2,
    'title'     => 'LFI + Extension Appending',
    'resolved'  => $resolved,
    'output'    => $output ?: null,
    'hint'      => 'The app appends .php to your input. Try path traversal sequences to escape the pages/ directory and hit a file without needing the .php suffix.',
]);
