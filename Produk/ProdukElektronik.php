<?php
namespace Produk;

require_once __DIR__ . '/Produk.php';

class ProdukElektronik extends Produk {

    private string $garansi;

    public function __construct(
        string $kode,
        string $nama,
        int $harga,
        int $stok,
        string $garansi
    ) {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->garansi = $garansi;
    }

    public function getGaransi() {
        return $this->garansi;
    }

    // Polymorphism: override method kategori
    public function getKategori(): string {
        return "Produk Elektronik";
    }
}