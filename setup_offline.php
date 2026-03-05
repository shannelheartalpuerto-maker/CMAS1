<?php
// setup_offline.php

$assets = [
    'assets/vendor/tailwindcss.js' => 'https://cdn.tailwindcss.com',
    'assets/vendor/html5-qrcode.min.js' => 'https://unpkg.com/html5-qrcode',
    'assets/vendor/chart.js' => 'https://cdn.jsdelivr.net/npm/chart.js',
    'assets/vendor/qrcode.min.js' => 'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js',
    'assets/vendor/fontawesome/css/all.min.css' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
    // FontAwesome Webfonts
    'assets/vendor/fontawesome/webfonts/fa-solid-900.woff2' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-solid-900.woff2',
    'assets/vendor/fontawesome/webfonts/fa-solid-900.ttf' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-solid-900.ttf',
    'assets/vendor/fontawesome/webfonts/fa-regular-400.woff2' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-regular-400.woff2',
    'assets/vendor/fontawesome/webfonts/fa-brands-400.woff2' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-brands-400.woff2',
];

echo "Starting download of assets...\n";

foreach ($assets as $path => $url) {
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
        echo "Created directory: $dir\n";
    }

    echo "Downloading: $url -> $path ... ";
    
    $content = @file_get_contents($url);
    
    if ($content === false) {
        echo "[FAILED]\n";
        // Try with curl if file_get_contents fails
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local dev environments
        $content = curl_exec($ch);
        curl_close($ch);
    }

    if ($content) {
        file_put_contents($path, $content);
        echo "[OK]\n";
    } else {
        echo "[FAILED (Curl also failed)]\n";
    }
}

echo "Download complete.\n";
?>
