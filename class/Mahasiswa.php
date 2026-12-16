<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi(string $programStudiBaru): void
    {
        $programStudiBaru = trim($programStudiBaru);
        if ($programStudiBaru !== '') {
            $this->programStudi = $programStudiBaru;
        }
    }

    public function getDataArray(): array
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'programStudi' => $this->programStudi,
        ];
    }

    public function tampilkanData(): void
    {
        echo 'NIM: ' . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . '<br>';
        echo 'Nama: ' . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . '<br>';
        echo 'Program Studi: ' . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8');
    }
}
