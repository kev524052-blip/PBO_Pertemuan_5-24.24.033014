
<?php

require_once 'Pegawai.php';

class Honorer extends Pegawai
{
    private int $jumlahJam;
    private float $upahPerJam;

    public function __construct(
        string $nama,
        int $jumlahJam,
        float $upahPerJam
    ) {
        parent::__construct($nama, 0);

        $this->jumlahJam = $jumlahJam;
        $this->upahPerJam = $upahPerJam;
    }

    public function hitungGaji(): float
    {
        return $this->jumlahJam * $this->upahPerJam;
    }
}
