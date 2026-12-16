<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct(string $kode, string $nama, int $harga, int $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, $harga);
        $this->stok = max(0, $stok);
    }

    public function ubahHarga(int $hargaBaru): bool
    {
        if ($hargaBaru < 0) {
            return false;
        }
        $this->harga = $hargaBaru;
        return true;
    }

    public function tambahStok(int $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }
        $this->stok += $jumlah;
        return true;
    }

    public function getInfoArray(): array
    {
        return [
            'kode' => $this->kode,
            'nama' => $this->nama,
            'harga' => $this->harga,
            'stok' => $this->stok,
        ];
    }

    public function tampilkanInfo(): void
    {
        echo 'Kode: ' . htmlspecialchars($this->kode, ENT_QUOTES, 'UTF-8') . '<br>';
        echo 'Nama: ' . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . '<br>';
        echo 'Harga: Rp ' . number_format($this->harga, 0, ',', '.') . '<br>';
        echo 'Stok: ' . (int)$this->stok . ' unit';
    }
}
