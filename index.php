<?php

declare(strict_types=1);

require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/Email.php';
require_once __DIR__ . '/WhatsApp.php';
require_once __DIR__ . '/Sms.php';

/**
 * @param array<int, Notifikasi> $notifikasi
 * @return array<int, string>
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasi as $kanal) {
        $hasil[] = $kanal->kirim($pesan);
    }

    return $hasil;
}

$lingkaran = new Lingkaran(7);
$persegi = new Persegi(5);
$persegiPanjang = new PersegiPanjang(3, 4);
$segitiga = new Segitiga(6, 4, 6, 5, 5);

echo "Lingkaran(7) -> Luas: {$lingkaran->luas()}, Keliling: {$lingkaran->keliling()}\n";
echo "Persegi(5) -> Luas: {$persegi->luas()}, Keliling: {$persegi->keliling()}\n";
echo "PersegiPanjang(3,4) -> Luas: {$persegiPanjang->luas()}, Keliling: {$persegiPanjang->keliling()}\n";
echo "Segitiga(6,4,6,5,5) -> Luas: {$segitiga->luas()}, Keliling: {$segitiga->keliling()}\n\n";

$kanalNotifikasi = [
    new Email('ruli.sihab@example.com'),
    new WhatsApp('081234567890'),
    new Sms('081234567890'),
];

$hasilKirim = kirimSemua($kanalNotifikasi, 'Jadwal kuliah PBO dimulai pukul 19.00 WIB.');
foreach ($hasilKirim as $log) {
    echo $log . "\n";
}
