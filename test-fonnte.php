<?php
$ch = curl_init("https://api.fonnte.com");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$body = curl_exec($ch);

var_dump($body);
var_dump(curl_error($ch));
var_dump(curl_getinfo($ch, CURLINFO_RESPONSE_CODE));

curl_close($ch);
