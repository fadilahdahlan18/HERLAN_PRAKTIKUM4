<?php

class Angsuran {
    private $pinjaman;
    private $bunga;
    private $lamaAngsuran;

    public function setPinjaman($pinjaman) {
        $this->pinjaman = $pinjaman;
    }

    public function getPinjaman() {
        return $this->pinjaman;
    }

    public function setBunga($bunga) {
        $this->bunga = $bunga;
    }

    public function getBunga() {
        return $this->bunga;
    }

    public function setLamaAngsuran($lamaAngsuran) {
        $this->lamaAngsuran = $lamaAngsuran;
    }

    public function getLamaAngsuran() {
        return $this->lamaAngsuran;
    }

    public function hitungAngsuranPokok() {
        return $this->pinjaman / $this->lamaAngsuran;
    }

    public function hitungBungaBulan($bulan) {
        $sisaPinjaman = $this->pinjaman - (($bulan - 1) * $this->hitungAngsuranPokok());
        return $sisaPinjaman * ($this->bunga / 100);
    }

    public function hitungTotalAngsuran($bulan) {
        return $this->hitungAngsuranPokok() + $this->hitungBungaBulan($bulan);
    }
}

// Data input
$pinjaman = 1000000;
$bunga = 10;
$lamaAngsuran = 5;

// Inisialisasi objek
$angsuran = new Angsuran();
$angsuran->setPinjaman($pinjaman);
$angsuran->setBunga($bunga);
$angsuran->setLamaAngsuran($lamaAngsuran);

// Tampilan Header
echo "Latihan 4<br>";
echo "TOKO PEGADAIAN SYARIAH<br>";
echo "Jl Keadilan No 16<br>";
echo "Telp 732746238<br>";
echo "Program Penghitung Besaran Angsuran Hutang<br>";
echo "Besaran Pinjaman : Rp." . number_format($angsuran->getPinjaman(), 0, ',', '.') . ";<br>";
echo "Masukan Besaran Bunga (%) : " . $angsuran->getBunga() . "<br>";
echo "Lama Angsuran (bulan) : " . $angsuran->getLamaAngsuran() . "<br><br>";

// Perulangan untuk menampilkan angsuran
for ($i = 1; $i <= $angsuran->getLamaAngsuran(); $i++) {
    $angsuranPokok = $angsuran->hitungAngsuranPokok();
    $bungaBulan = $angsuran->hitungBungaBulan($i);
    $totalAngsuran = $angsuran->hitungTotalAngsuran($i);
    
    // Percabangan untuk penamaan angsuran
    if ($i == 1) {
        $urutan = "pertama";
    } elseif ($i == 2) {
        $urutan = "kedua";
    } elseif ($i == 3) {
        $urutan = "ketiga";
    } elseif ($i == 4) {
        $urutan = "keempat";
    } elseif ($i == 5) {
        $urutan = "kelima";
    }

    echo "Angsuran " . $urutan . " : " . number_format($angsuranPokok, 0, ',', '.') . " + " . number_format($bungaBulan, 0, ',', '.') . " = " . number_format($totalAngsuran, 0, ',', '.') . "<br>";
}

?>