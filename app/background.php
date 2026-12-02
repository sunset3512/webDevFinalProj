<?php
// add another background removing option
function removeBackground(string $sourcePath, string $apiKey): string{
    $curl = curl_init('https://api.remove.bg/v1.0/removebg');
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['X-Api-Key: ' . $apiKey],
        CURLOPT_POSTFIELDS => [
            'image_file' => new CURLFile($sourcePath),
            'size' => 'auto',
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
    ]);

    $result = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if($result === false || $status !== 200){
        throw new RuntimeException('Background removal failed (HTTP ' . $status . ').');
    }

    return $result; 
}
