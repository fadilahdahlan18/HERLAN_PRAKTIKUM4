<?php
class Segitiga {
    var $tinggi;

    // Setter untuk tinggi segitiga
    function setTinggi($tinggi) {
        $this->tinggi = $tinggi;
    }

    // Getter untuk tinggi
    function getTinggi() {
        return $this->tinggi;
    }

    // Segitiga tengah
    function segitigaTengah() {
        $n = $this->getTinggi();
        for ($i = 1; $i <= $n; $i++) {
            echo str_repeat("&nbsp;", $n - $i);
            echo str_repeat("* ", 2 * $i - 1);
            echo "<br>";
        }
    }

    // Segitiga kiri
    function segitigaKiri() {
        $n = $this->getTinggi();
        for ($i = 1; $i <= $n; $i++) {
            echo str_repeat("* ", $i) . "<br>";
        }
        for ($i = $n - 1; $i >= 1; $i--) {
            echo str_repeat("* ", $i) . "<br>";
        }
    }

    // Segitiga kanan
    function segitigaKanan() {
        $n = $this->getTinggi();
        for ($i = 1; $i <= $n; $i++) {
            echo str_repeat("&nbsp;", $n - $i);
            echo str_repeat("* ", $i) . "<br>";
        }
        for ($i = $n - 1; $i >= 1; $i--) {
            echo str_repeat("&nbsp;", $n - $i);
            echo str_repeat("* ", $i) . "<br>";
        }
    }
}

// Pemanggilan
$segitiga = new Segitiga();
$segitiga->setTinggi(5);

// Simpan semua jenis segitiga dalam array
$daftarSegitiga = ["Tengah", "Kiri", "Kanan"];

// Loop array untuk menampilkan semua segitiga
foreach ($daftarSegitiga as $jenis) {
    echo "<h3>Segitiga $jenis</h3>";
    if ($jenis == "Tengah") {
        $segitiga->segitigaTengah();
    } elseif ($jenis == "Kiri") {
        $segitiga->segitigaKiri();
    } elseif ($jenis == "Kanan") {
        $segitiga->segitigaKanan();
    }
    echo "<br>";
}
?>