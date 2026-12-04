
<?php
session_start();

// Inisialisasi Session untuk menyimpan riwayat BMI
if (!isset($_SESSION["riwayatBMI"])) {
    $_SESSION["riwayatBMI"] = [];
}

// Variabel untuk menyimpan hasil perhitungan BMI dan kategori (Modul 1)
$bmi = null;
$category = "";
$message = "";
$beratBadan = "";
$tinggiBadan = "";

// Function untuk menghitung BMI (Modul 4)
function hitungBMI($berat, $tinggi) {
    $tinggiMeter = $tinggi / 100;
    return round($berat / ($tinggiMeter * $tinggiMeter), 2);
}

// Pengkondisian (Modul 2)
class KalkulatorBMI {
    public function tentukanKategori($bmi) {
        if ($bmi < 18.5) {
            return "Dibawah Berat Badan Normal";
        } elseif ($bmi < 25) {
            return "Berat Normal";
        } elseif ($bmi < 30) {
            return "Kelebihan Berat Badan";
        } else {
            return "Obesitas";
        }
    }
}

// Encapsulation dan Class Stack untuk menyimpan data BMI (Modul 5 dan Modul 6)
class Stack {
    private $data = [];

    // Menambahkan data ke Stack
    public function push($item) {
        $this->data[] = $item;
    }

    // Menghapus data paling atas
    public function pop() {
        return array_pop($this->data);
    }

    // Menghapus seluruh data Stack
    public function clear() {
        $this->data = [];
    }

    // Mengambil seluruh data Stack
    public function getData() {
        return $this->data;
    }
}

// Membuat Object Stack
$riwayat = new Stack();

// Memasukkan riwayat sebelumnya ke Stack
foreach ($_SESSION["riwayatBMI"] as $data) {
    $riwayat->push($data);
}

// Pengkondisian untuk memeriksa apakah form telah disubmit (Modul 2)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Memeriksa apakah tombol hapus seluruh riwayat ditekan
    if (isset($_POST["hapusHistory"])) {

        // Menghapus seluruh riwayat
        $riwayat->clear();

        // Menyimpan Stack yang sudah kosong ke Session
        $_SESSION["riwayatBMI"] = $riwayat->getData();

    } else {

        // Mengambil input pengguna
        $beratBadan = $_POST["beratBadan"] ?? "";
        $tinggiBadan = $_POST["tinggiBadan"] ?? "";

        // Validasi input
        if (
            !is_numeric($beratBadan) ||
            !is_numeric($tinggiBadan) ||
            $beratBadan <= 0 ||
            $tinggiBadan <= 0
        ) {
            $message = "Masukkan berat dan tinggi badan yang valid!";

        } else {

            // Menghitung BMI menggunakan Function
            $bmi = hitungBMI($beratBadan, $tinggiBadan);

            // Membuat Object dari Class KalkulatorBMI
            $kalkulator = new KalkulatorBMI();

            // Memanggil Method untuk menentukan kategori
            $category = $kalkulator->tentukanKategori($bmi);

            // Menambahkan hasil BMI terbaru ke Stack
            $riwayat->push([
                "berat" => $beratBadan,
                "tinggi" => $tinggiBadan,
                "bmi" => $bmi,
                "kategori" => $category,
                "waktu" => date("d-m-Y H:i:s")
            ]);

            // Menyimpan Stack ke Session
            $_SESSION["riwayatBMI"] = $riwayat->getData();
        }
    }
}
?>

<!-- HTML untuk menampilkan GUI Kalkulator BMI (Modul 8) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator BMI</title>

    <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="GUI.css">
</head>
<body>

<!-- Container utama -->
<div class="container">

    <!-- Header program -->
    <div class="header">
        <h1>Kalkulator BMI</h1>
        <p>Hitung Indeks Massa Tubuh Anda</p>
    </div>

    <!-- Form input berat dan tinggi badan -->
    <form method="POST" action="">

        <!-- Input berat badan -->
        <div class="form-group">
            <label for="beratBadan">Berat Badan (kg)</label>
            <input
                type="number"
                id="beratBadan"
                name="beratBadan"
                placeholder="Masukkan berat badan Anda"
                min="0.1"
                step="any"
                value="<?= htmlspecialchars((string)$beratBadan) ?>"
                required
            >
        </div>

        <!-- Input tinggi badan -->
        <div class="form-group">
            <label for="tinggiBadan">Tinggi Badan (cm)</label>
            <input
                type="number"
                id="tinggiBadan"
                name="tinggiBadan"
                placeholder="Masukkan tinggi badan Anda"
                min="0.1"
                step="any"
                value="<?= htmlspecialchars((string)$tinggiBadan) ?>"
                required
            >
        </div>

        <!-- Tombol untuk menghitung BMI -->
        <button type="submit">Kalkulasi</button>

    </form>

    <!-- Menampilkan pesan kesalahan -->
    <?php if ($message): ?>
        <div class="result error">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Menampilkan hasil BMI -->
    <?php if ($bmi !== null): ?>
        <div class="result">
            <h2>Hasil BMI Anda</h2>

            <div class="bmi-value">
                <?= number_format($bmi, 2) ?>
            </div>

            <p class="category">
                <?= htmlspecialchars($category) ?>
            </p>
        </div>
    <?php endif; ?>

    <!-- Menampilkan riwayat perhitungan BMI -->
    <div class="history">
        <h3>Riwayat Perhitungan BMI</h3>

        <?php if (!empty($_SESSION["riwayatBMI"])): ?>

            <!-- Tombol untuk menghapus seluruh riwayat -->
            <form method="POST" action="">
                <button
                    type="submit"
                    name="hapusHistory"
                    class="delete-button"
                    onclick="return confirm('Apakah kamu yakin ingin menghapus seluruh riwayat?')"
                >
                    Hapus Semua Riwayat
                </button>
            </form>

            <!-- Perulangan untuk menampilkan riwayat -->
            <?php foreach ($_SESSION["riwayatBMI"] as $index => $data): ?>

                <div class="history-item">
                    <h4>Perhitungan <?= $index + 1 ?></h4>

                    <p>Berat: <?= htmlspecialchars((string)$data["berat"]) ?> kg</p>
                    <p>Tinggi: <?= htmlspecialchars((string)$data["tinggi"]) ?> cm</p>
                    <p>BMI: <?= number_format($data["bmi"], 2) ?></p>
                    <p>Kategori: <?= htmlspecialchars($data["kategori"]) ?></p>
                    <small><?= htmlspecialchars($data["waktu"]) ?></small>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Belum ada riwayat perhitungan.</p>

        <?php endif; ?>
    </div>

    <!-- Menampilkan informasi kategori BMI -->
    <div class="info">
        <h3>Kategori Nilai BMI</h3>
        <p>BMI &lt; 18.5 : Dibawah Berat Badan Normal</p>
        <p>18.5 ≤ BMI &lt; 25 : Berat Normal</p>
        <p>25 ≤ BMI &lt; 30 : Kelebihan Berat Badan</p>
        <p>BMI ≥ 30 : Obesitas</p>
    </div>

</div>

</body>
</html>
