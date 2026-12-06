<?php

declare(strict_types=1);

require_once __DIR__ . '/DapatDicetak.php';
require_once __DIR__ . '/Kelas.php';

class JadwalPelajaran implements DapatDicetak
{
    /** @var array<int, string> */
    private array $sesi = [];

    public function __construct(
        public Kelas $kelas,
        string $mapelPertama
    ) {
        $this->sesi[] = $mapelPertama;
    }

    public function tambahSesi(string $mapel): void
    {
        $this->sesi[] = $mapel;
    }

    public function cetak(): string
    {
        $daftarSesi = implode(', ', $this->sesi);

        return "Jadwal Kelas {$this->kelas->nama}: {$daftarSesi}";
    }
}
