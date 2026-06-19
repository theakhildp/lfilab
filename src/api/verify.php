<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$flags = [
    1 => 'FLAG{lfi_basic_passwd_read}',
    2 => 'FLAG{extension_append_bypass}',
    3 => 'FLAG{dir_listing_secrets}',
    4 => 'FLAG{blacklist_str_replace_bypass}',
    5 => 'FLAG{rfi_protocol_bypass}',
    6 => 'FLAG{php_filter_base64}',
    7 => 'FLAG{log_poisoning_rce}',
    8 => 'FLAG{php_input_wrapper}',
];

$submitted = $_GET['flag'] ?? '';
$valid = in_array($submitted, $flags);
$challengeId = $valid ? array_search($submitted, $flags) : null;

echo json_encode([
    'valid'       => $valid,
    'challengeId' => $challengeId,
]);
