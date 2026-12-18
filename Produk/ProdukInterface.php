<?php
namespace Produk;

interface ProdukInterface {
    public function getKategori(): string;
    public function total(): float;
}