<?php
// Challenge 7: Log Poisoning via LFI - Hard
//
// The real test here is achieving RCE, not just echoing a string you wrote yourself.
// Step 1: Inject PHP code into User-Agent (e.g. to read a server-side secret file
//         you do NOT already know the contents of).
// Step 2: Include the poisoned log file via ?page= to execute your injected code.
//
// The flag lives in /var/lfilab_rce_secret.txt — a file only readable by achieving
// actual code execution on the server. Simply submitting the flag string in your
// User-Agent and "getting it back" proves nothing; you must use your injected code
// to read a file you don't already have local access to.

$page = $_GET['page'] ?? '';

$ua      = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$logLine = "[" . date('Y-m-d H:i:s') . "] Page: $page | UA: $ua\n";
file_put_contents('/var/log/lfilab/app.log', $logLine, FILE_APPEND);

if (empty($page)) {
    header('Content-Type: application/json');
    echo json_encode([
        'challenge' => 7,
        'title'     => 'Log Poisoning via LFI',
        'hint'      => 'Step 1: Send a request with PHP code in the User-Agent header — it gets written to the app log verbatim. Step 2: Use ?page= to include the log file, executing your injected code. The flag is in a file you do not have direct access to — your injected code must read it server-side.',
        'log_path'  => '/var/log/lfilab/app.log',
        'secret_path' => '/var/lfilab_rce_secret.txt',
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
    'challenge' => 7,
    'page'      => $page,
    'output'    => $output ?: null,
    'hint'      => 'Poison step done? Now include /var/log/lfilab/app.log via ?page= to execute your payload.',
]);
