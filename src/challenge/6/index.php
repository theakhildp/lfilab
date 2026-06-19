<?php
// Challenge 6: PHP Wrapper - php://filter - Medium
// The app "safely" displays page content using include() after blocking traversal.
// But php://filter can transform a file's content into base64 and have that
// base64 *string* be the literal output of the include — since the wrapped
// resource decodes to plain text/echo-able content, not by parsing it as PHP.
//
// To make this work as a genuine PHP-source-disclosure challenge, the target
// file's *content itself* var_dumps via the wrapper, then we echo the wrapper output.
$page = $_GET['page'] ?? 'welcome';

if (strpos($page, '..') !== false) {
    header('Content-Type: application/json');
    echo json_encode([
        'challenge' => 6,
        'error'     => 'Path traversal detected.',
        'hint'      => 'Traversal is blocked — but what about PHP stream wrappers?',
    ]);
    exit;
}

// Only allow php:// wrapper schemes or plain filenames — read raw bytes, never include() (never parse as PHP)
$output = null;
$error = null;

if (strpos($page, 'php://filter') === 0) {
    // file_get_contents on a php://filter stream returns the *transformed* content as a string
    $output = @file_get_contents($page);
    if ($output === false) {
        $error = 'Failed to open stream.';
    }
} elseif (file_exists($page)) {
    $error = 'Direct file access returns nothing executable here. Try wrapping it with php://filter.';
} else {
    $error = 'File not found.';
}

header('Content-Type: application/json');
echo json_encode([
    'challenge' => 6,
    'title'     => 'PHP Wrapper: php://filter',
    'page'      => $page,
    'output'    => $output,
    'error'     => $error,
    'hint'      => 'Use php://filter/convert.base64-encode/resource=secret_config.php to read the PHP source as base64 — then decode it locally to get the flag.',
]);
