<?php

class Mahasiswa {
    private $nama;
    private $kelas;
    private $mataKuliah;
    private $nilai;

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setKelas($kelas) {
        $this->kelas = $kelas;
    }

    public function getKelas() {
        return $this->kelas;
    }

    public function setMataKuliah($mataKuliah) {
        $this->mataKuliah = $mataKuliah;
    }

    public function getMataKuliah() {
        return $this->mataKuliah;
    }

    public function setNilai($nilai) {
        $this->nilai = $nilai;
    }

    public function getNilai() {
        return $this->nilai;
    }

    public function statusKuis() {
        if ($this->nilai >= 60) {
            return "Lulus Kuis";
        } else {
            return "Tidak Lulus Kuis";
        }
    }
}

$dataMahasiswa = [
    ['Aditya', 'SI 2', 'Pemrograman Berorientasi Objek', 80],
    ['Shinta', 'SI 2', 'Pemrograman Berorientasi Objek', 75],
    ['Ineu', 'SI 2', 'Pemrograman Berorientasi Objek', 55]
];

foreach ($dataMahasiswa as $data) {
    $mahasiswa = new Mahasiswa();
    $mahasiswa->setNama($data[0]);
    $mahasiswa->setKelas($data[1]);
    $mahasiswa->setMataKuliah($data[2]);
    $mahasiswa->setNilai($data[3]);

    echo "Nama : " . $mahasiswa->getNama() . "<br>";
    echo "Kelas : " . $mahasiswa->getKelas() . "<br>";
    echo "Mata Kuliah : " . $mahasiswa->getMataKuliah() . "<br>";
    echo "Nilai : " . $mahasiswa->getNilai() . "<br>";
    echo $mahasiswa->statusKuis() . "<br>";
    echo "<hr>";
}

?>