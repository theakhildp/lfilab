<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$challenges = [
    ['id'=>1,'title'=>'Basic LFI',                   'category'=>'Local File Inclusion',  'difficulty'=>'Easy',   'endpoint'=>'GET /challenge/1/?page=',   'hint'=>'The page parameter goes straight into include(). No filtering whatsoever. The target file isn\'t named in this app — fuzz for it with a common LFI wordlist (see wordlists/lfi-targets.txt).'],
    ['id'=>2,'title'=>'LFI + Extension Append',       'category'=>'Local File Inclusion',  'difficulty'=>'Easy',   'endpoint'=>'GET /challenge/2/?page=',   'hint'=>'App appends .php to your input. Find a way to include a file that doesn\'t need the suffix.'],
    ['id'=>3,'title'=>'Directory Listing',             'category'=>'Directory Traversal',   'difficulty'=>'Easy',   'endpoint'=>'GET /challenge/3/files/',    'hint'=>'Apache Options +Indexes is enabled. No parameter needed — just browse.'],
    ['id'=>4,'title'=>'LFI Blacklist Bypass',          'category'=>'Local File Inclusion',  'difficulty'=>'Medium', 'endpoint'=>'GET /challenge/4/?page=',   'hint'=>'str_replace strips "../" once. What if the traversal sequence contains itself?'],
    ['id'=>5,'title'=>'Remote File Inclusion',         'category'=>'Remote File Inclusion', 'difficulty'=>'Medium', 'endpoint'=>'GET /challenge/5/?url=',    'hint'=>'http:// and https:// are blocked. PHP supports other URL schemes for remote inclusion.'],
    ['id'=>6,'title'=>'PHP Filter Wrapper',            'category'=>'PHP Wrappers',          'difficulty'=>'Medium', 'endpoint'=>'GET /challenge/6/?page=',   'hint'=>'Use php://filter to read PHP source as base64 without executing it.'],
    ['id'=>7,'title'=>'Log Poisoning via LFI',         'category'=>'Log Poisoning',         'difficulty'=>'Hard',   'endpoint'=>'GET /challenge/7/?page=',   'hint'=>'Two steps: poison the log with a PHP payload in User-Agent, then include the log file.'],
    ['id'=>8,'title'=>'data:// & php://input Wrappers','category'=>'PHP Wrappers',          'difficulty'=>'Hard',   'endpoint'=>'GET /challenge/8/?page=',   'hint'=>'Execute PHP without a file on disk using data:// or php://input wrappers.'],
];

echo json_encode(['challenges' => $challenges]);
