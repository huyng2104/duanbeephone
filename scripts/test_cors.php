<?php
$url = 'http://127.0.0.1:8000/api/products';
$options = [
    'http' => [
        'method' => 'GET',
        'header' => "Origin: http://localhost:5175\r\n",
        'ignore_errors' => true,
    ],
];
$ctx = stream_context_create($options);
$result = @file_get_contents($url, false, $ctx);
echo "Response length: " . strlen((string)$result) . PHP_EOL;
if (isset($http_response_header)) {
    foreach ($http_response_header as $h) {
        echo $h . PHP_EOL;
    }
}
