<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';
require_once __DIR__ . '/Kelas.php';
require_once __DIR__ . '/WaliKelas.php';
require_once __DIR__ . '/JadwalPelajaran.php';

$kelas = new Kelas('X RPL 1');
$kelas->tambahSiswa(new Siswa('1001', 'Andi'));
$kelas->tambahSiswa(new Siswa('1002', 'Nadya Khairina'));

$waliKelas = new WaliKelas('Budi Santoso', '198501012010011001');
$jadwal = new JadwalPelajaran($kelas, 'Pemrograman Berorientasi Objek');
$jadwal->tambahSesi('Basis Data');

echo "Kelas: {$kelas->nama} | Jumlah Siswa: {$kelas->jumlahSiswa()}\n";
echo "Daftar Nama: " . implode(', ', $kelas->daftarNama()) . "\n";
echo "Wali Kelas: {$waliKelas->getNama()} ({$waliKelas->nip})\n";
echo $jadwal->cetak() . "\n";
