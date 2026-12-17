
<?php

require_once __DIR__ . '/Pegawai.php';

class Sekolah
{
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $pegawai): void
    {
        $this->daftarPegawai[] = $pegawai;
    }

    public function tampilkanPegawai(): void
    {
        foreach ($this->daftarPegawai as $pegawai) {
            $pegawai->info();

            echo "--------------------------" . PHP_EOL;
        }
    }

    public function totalGaji(): float
    {
        $total = 0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }
}
