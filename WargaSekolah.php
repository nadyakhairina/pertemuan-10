<?php

declare(strict_types=1);

class WargaSekolah
{
    public function __construct(
        public string $nama
    ) {
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}
