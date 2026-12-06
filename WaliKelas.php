<?php

declare(strict_types=1);

require_once __DIR__ . '/WargaSekolah.php';

class WaliKelas extends WargaSekolah
{
    public function __construct(
        string $nama,
        public string $nip
    ) {
        parent::__construct($nama);
    }
}
