<?php
// Challenge 3: Directory Listing - Easy
header('Content-Type: application/json');
echo json_encode([
    'challenge' => 3,
    'title'     => 'Directory Listing',
    'hint'      => 'Apache directory listing is enabled somewhere nearby. Look around the /challenge/3/ path for exposed directories.',
    'note'      => 'No ?param needed for this one — use your browser or curl to explore.',
]);
