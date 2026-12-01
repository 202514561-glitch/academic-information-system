
<?php

echo "PHP VERSION: " . PHP_VERSION . PHP_EOL;
echo "PHP INI: " . php_ini_loaded_file() . PHP_EOL;
echo "curl.cainfo: " . ini_get('curl.cainfo') . PHP_EOL;
echo "openssl.cafile: " . ini_get('openssl.cafile') . PHP_EOL;

$caFile = 'C:/php-8.5.11/extras/ssl/cacert.pem';

echo "CA FILE EXISTS: " . (file_exists($caFile) ? 'YES' : 'NO') . PHP_EOL;

$ch = curl_init(
    'https://psgc.cloud/api/v2/regions/0300000000/provinces'
);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_CAINFO => $caFile,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);

$response = curl_exec($ch);

echo "HTTP STATUS: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "CURL ERROR: " . curl_error($ch) . PHP_EOL;

unset($ch);
