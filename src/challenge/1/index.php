<?php
// Challenge 1: Basic LFI - Easy
$page = $_GET['page'] ?? 'welcome';
$file = $page;

ob_start();
if (file_exists($file)) {
    include($file);
} else {
    echo "<!-- Page not found: $file -->";
}
$output = ob_get_clean();

header('Content-Type: application/json');
echo json_encode([
    'challenge' => 1,
    'title'     => 'Basic LFI',
    'page'      => $page,
    'output'    => $output ?: null,
    'hint'      => 'The ?page= parameter is passed directly to include(). Try reading system files.',
]);
