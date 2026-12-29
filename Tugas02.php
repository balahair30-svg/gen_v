<?php
$namaProduk   = "Es Kopi Susu Gula Aren";
$hargaSatuan  = 18000;
$jumlahBeli   = 3;
$diskonPersen = 0.1;
$tersedia     = true;
$varianRasa   = ["Original", "Less Sugar", "Matcha"];

$subtotal   = $hargaSatuan * $jumlahBeli;
$potongan   = $subtotal * $diskonPersen;
$totalBayar = $subtotal - $potongan;

echo "<pre>";
echo "RINGKASAN TRANSAKSI\n";
echo "-------------------\n";
echo "Produk       : $namaProduk\n";
echo "Varian Rasa  : " . implode(", ", $varianRasa) . "\n";
echo "Status       : " . ($tersedia ? "Tersedia" : "Habis") . "\n";
echo "Harga Satuan : Rp " . number_format($hargaSatuan, 0, ",", ".") . "\n";
echo "Jumlah Beli  : $jumlahBeli\n";
echo "Subtotal     : Rp " . number_format($subtotal, 0, ",", ".") . "\n";
echo "Potongan     : Rp " . number_format($potongan, 0, ",", ".") . "\n";
echo "Total Bayar  : Rp " . number_format($totalBayar, 0, ",", ".") . "\n\n";

echo "INSPEKSI TIPE DATA\n";
echo "------------------\n";
var_dump(
    $namaProduk,
    $hargaSatuan,
    $jumlahBeli,
    $diskonPersen,
    $tersedia,
    $varianRasa,
    $subtotal,
    $potongan,
    $totalBayar
);
echo "</pre>";
