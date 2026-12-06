<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';

class Kelas
{
    /** @var array<int, Siswa> */
    private array $daftarSiswa = [];

    public function __construct(
        public string $nama
    ) {
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    /** @return array<int, string> */
    public function daftarNama(): array
    {
        return array_map(
            static fn (Siswa $siswa): string => $siswa->getNama(),
            $this->daftarSiswa
        );
    }

    /** @return array<int, Siswa> */
    public function getDaftarSiswa(): array
    {
        return $this->daftarSiswa;
    }
}
