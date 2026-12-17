
<?php

abstract class Pegawai
{
    protected string $nama;
    protected float $gajiPokok;

    public function __construct(
        string $nama,
        float $gajiPokok
    ) {
        $this->nama = $nama;
        $this->gajiPokok = $gajiPokok;
    }

    abstract public function hitungGaji(): float;

    final public function info(): void
    {
        echo "Nama : " . $this->nama . PHP_EOL;
        echo "Gaji : Rp " . number_format(
            $this->hitungGaji(),
            0,
            ',',
            '.'
        ) . PHP_EOL;
    }
}
