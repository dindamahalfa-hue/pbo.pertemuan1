<?php
namespace Produk;

class ProdukElektronik extends Produk {

    private string $garansi;

    public function __construct($kode, $nama, $harga, $stok, $garansi) {

        parent::__construct($kode, $nama, $harga, $stok);

        $this->garansi = $garansi;
    }

    public function getGaransi() {
        return $this->garansi;
    }
}