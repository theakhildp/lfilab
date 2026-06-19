<?php
// Challenge 5: Remote File Inclusion - Medium
$page = $_GET['url'] ?? '';

if (preg_match('/^https?:\/\//i', $page)) {
    header('Content-Type: application/json');
    echo json_encode([
        'challenge' => 5,
        'error'     => 'Remote URLs are not allowed.',
        'hint'      => 'http:// and https:// are blocked. What other URL schemes does PHP support for remote inclusion?',
    ]);
    exit;
}

if (empty($page)) {
    header('Content-Type: application/json');
    echo json_encode([
        'challenge' => 5,
        'title'     => 'Remote File Inclusion',
        'hint'      => 'Supply a ?url= parameter. http:// and https:// are filtered — try other schemes like ftp://. A payload host is reachable on the internal network at ftp://rfi-host/flag.php',
    ]);
    exit;
}

ob_start();
try {
    include($page);
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}
$output = ob_get_clean();

$flagFound = strpos($output, 'FLAG{rfi_protocol_bypass}') !== false;

header('Content-Type: application/json');
echo json_encode([
    'challenge' => 5,
    'title'     => 'Remote File Inclusion',
    'url'       => $page,
    'output'    => $output ?: null,
    'flag'      => $flagFound ? 'FLAG{rfi_protocol_bypass}' : null,
    'hint'      => $flagFound ? 'RFI successful!' : 'Include a remote file containing the PHP flag string.',
]);
