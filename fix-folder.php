<?php
$base = __DIR__ . '/../storage/framework';
$dirs = [
    $base . '/views',
    $base . '/sessions',
    $base . '/cache',
    $base . '/cache/data',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
        echo "✅ Berhasil Membuat: $dir <br>";
    } else {
        echo "ℹ️ Sudah Ada: $dir <br>";
    }
}
echo "<h3>Selesai! Sekarang silakan buka kembali <a href='/'>crearteev.com</a></h3>";
