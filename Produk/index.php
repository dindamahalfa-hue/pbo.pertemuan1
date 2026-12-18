<?php

require_once 'Produk.php';
require_once 'ProdukElektronik.php';

use Produk\Produk;
use Produk\ProdukElektronik;

// Membuat object
$produk1 = new Produk(
    "P001",
    "Buku",
    50000,
    10
);

$produk2 = new ProdukElektronik(
    "P002",
    "Laptop",
    10000000,
    5,
    "2 Tahun"
);

// Polymorphism
$daftarProduk = [$produk1, $produk2];

echo "<h2>Data Produk</h2>";

foreach ($daftarProduk as $produk) {

    echo "Kode Produk: " . $produk->getKode();
    echo "<br>";

    echo "Nama Produk: " . $produk->getNama();
    echo "<br>";

    echo "Harga: Rp " . number_format($produk->getHarga(), 0, ',', '.');
    echo "<br>";

    echo "Stok: " . $produk->getStok();
    echo "<br>";

    echo "Kategori: " . $produk->getKategori();
    echo "<br>";

    echo "Pajak: " . $produk->pajak() . "%";
    echo "<br>";

    echo "Total Harga: Rp " .
        number_format($produk->total(), 0, ',', '.');
    echo "<br>";

    if ($produk instanceof ProdukElektronik) {
        echo "Garansi: " . $produk->getGaransi();
        echo "<br>";
    }

    echo "<hr>";
}