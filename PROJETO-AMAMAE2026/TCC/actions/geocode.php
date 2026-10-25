<?php
function geocode_nominatim($address)
{
    $address = urlencode($address);
    $url = "https://nominatim.openstreetmap.org/search?format=json&limit=1&q={$address}";
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_USERAGENT => $_ENV['NOMINATIM_USER_AGENT'] ?? 'Amamae/1.0 (tcc-amamae)'
    ]);
    $resp = curl_exec($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($http !== 200 || !$resp)
        return null;
    $data = json_decode($resp, true);
    if (empty($data))
        return null;
    return ['lat' => (float) $data[0]['lat'], 'lon' => (float) $data[0]['lon']];
}
?>