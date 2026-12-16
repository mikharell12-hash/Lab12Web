<?php
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct(string $warna = 'Biru', string $merk = 'BMW', int $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna(string $warnaBaru): void
    {
        $this->warna = $warnaBaru;
    }

    public function getInfoArray(): array
    {
        return [
            'merk' => $this->merk,
            'warna' => $this->warna,
            'harga' => $this->harga,
        ];
    }

    public function tampilkanInfo(): void
    {
        echo 'Merk: ' . htmlspecialchars($this->merk, ENT_QUOTES, 'UTF-8') . '<br>';
        echo 'Warna: ' . htmlspecialchars($this->warna, ENT_QUOTES, 'UTF-8') . '<br>';
        echo 'Harga: Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
