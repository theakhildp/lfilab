<?php
// Challenge 4: LFI Blacklist Bypass - Medium
$page = $_GET['page'] ?? 'index';
$blacklist = ['../'];
$page = str_replace($blacklist, '', $page);
$file = "templates/" . $page;

ob_start();
include($file); // intentionally no file_exists() guard — real warning leaks the resolved path on failure
$output = ob_get_clean();

header('Content-Type: application/json');
echo json_encode([
    'challenge' => 4,
    'title'     => 'LFI Blacklist Bypass',
    'resolved'  => $file,
    'output'    => $output ?: null,
    'hint'      => '../ is stripped with str_replace — but only once. What happens if you nest the traversal sequence? Failed attempts leak the real filesystem path via PHP warnings — use that to calibrate your directory depth.',
]);
