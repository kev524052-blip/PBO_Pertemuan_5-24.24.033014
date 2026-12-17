
<?php

require_once 'Pegawai.php';

class Staf extends Pegawai
{
    private float $uangLembur;

    public function __construct(
        string $nama,
        float $gajiPokok,
        float $uangLembur
    ) {
        parent::__construct($nama, $gajiPokok);

        $this->uangLembur = $uangLembur;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok + $this->uangLembur;
    }
}
