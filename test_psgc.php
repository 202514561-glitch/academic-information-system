<?php

$ch = curl_init("https://psgc.cloud/api/v2/regions/0300000000/provinces");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 20);

$response = curl_exec($ch);

echo "HTTP STATUS: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "CURL ERROR: " . curl_error($ch) . PHP_EOL;
echo substr((string) $response, 0, 1000) . PHP_EOL;

curl_close($ch);
