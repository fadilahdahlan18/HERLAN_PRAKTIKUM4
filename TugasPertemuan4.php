<?php
class BangunRuang {
    var $nama;
    var $sisi;
    var $jari2;
    var $tinggi;

    // Setter
    function setData($nama, $sisi, $jari2, $tinggi) {
        $this->nama = $nama;
        $this->sisi = $sisi;
        $this->jari2 = $jari2;
        $this->tinggi = $tinggi;
    }

    // Getter
    function getNama() { return $this->nama; }
    function getSisi() { return $this->sisi; }
    function getJari2() { return $this->jari2; }
    function getTinggi() { return $this->tinggi; }

    // Hitung volume dengan percabangan if/else
    function hitungVolume() {
        if ($this->nama == "Bola") {
            return (4/3) * pi() * pow($this->jari2, 3);
        } elseif ($this->nama == "Kerucut") {
            return (1/3) * pi() * pow($this->jari2, 2) * $this->tinggi;
        } elseif ($this->nama == "Limas Segi Empat") {
            return (1/3) * pow($this->sisi, 2) * $this->tinggi;
        } elseif ($this->nama == "Kubus") {
            return pow($this->sisi, 3);
        } elseif ($this->nama == "Tabung") {
            return pi() * pow($this->jari2, 2) * $this->tinggi;
        } else {
            return 0;
        }
    }
}

// Data array bangun ruang
$data = [
    ["Bola", 0, 7, 0],
    ["Kerucut", 0, 14, 10],
    ["Limas Segi Empat", 8, 0, 24],
    ["Kubus", 30, 0, 0],
    ["Tabung", 0, 7, 10]
];

// Perulangan untuk tampilkan data
foreach ($data as $d) {
    $obj = new BangunRuang();
    $obj->setData($d[0], $d[1], $d[2], $d[3]);

    echo "Jenis Bangun Ruang : " . $obj->getNama() . "<br>";
    echo "Sisi              : " . $obj->getSisi() . "<br>";
    echo "Jari-jari         : " . $obj->getJari2() . "<br>";
    echo "Tinggi            : " . $obj->getTinggi() . "<br>";
    echo "Volume            : " . $obj->hitungVolume() . "<br><br>";
}
?>