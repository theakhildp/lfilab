<?php
// Challenge 8: PHP Wrappers - data:// and php://input - Hard
//
// The real test is achieving code execution via a wrapper and using it to read
// a server-side secret you don't already know — not just echoing a string you wrote.
// The flag lives in /var/lfilab_wrapper_secret.txt.

$page = $_GET['page'] ?? '';

if (preg_match('/\.\./', $page)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Traversal blocked.']);
    exit;
}

if (empty($page)) {
    header('Content-Type: application/json');
    echo json_encode([
        'challenge' => 8,
        'title'     => 'PHP Wrappers: data:// and php://input',
        'hint'      => 'Use data://text/plain;base64,<b64 PHP> or php://input (with a POST body) to execute PHP without a file on disk. The flag lives in /var/lfilab_wrapper_secret.txt — your injected code must read it server-side.',
        'secret_path' => '/var/lfilab_wrapper_secret.txt',
    ]);
    exit;
}

ob_start();
try {
    include($page);
} catch (Throwable $e) {
    echo $e->getMessage();
}
$output = ob_get_clean();

header('Content-Type: application/json');
echo json_encode([
    'challenge' => 8,
    'page'      => $page,
    'output'    => $output ?: null,
]);
