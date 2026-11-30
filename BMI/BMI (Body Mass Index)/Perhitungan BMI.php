<?php
$bmi = null;
$category = "";
$message = "";

$beratBadan = "";
$tinggiBadan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $beratBadan = $_POST["beratBadan"] ?? "";
    $tinggiBadan = $_POST["tinggiBadan"] ?? "";

    if (!is_numeric($beratBadan) || !is_numeric($tinggiBadan) ||
        $beratBadan <= 0 || $tinggiBadan <= 0) {

        $message = "Masukkan berat dan tinggi badan yang valid!";

    } else {

        $tinggiBadanMeter = $tinggiBadan / 100;

        $bmi = $beratBadan / ($tinggiBadanMeter * $tinggiBadanMeter);
        $bmi = round($bmi, 2);

        if ($bmi < 18.5) {
            $category = "Dibawah Berat Badan Normal";
        } elseif ($bmi < 25) {
            $category = "Berat Normal";
        } elseif ($bmi < 30) {
            $category = "Kelebihan Berat Badan";
        } else {
            $category = "Obesitas";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator BMI</title>

    <link rel="stylesheet" href="GUI.css">
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Kalkulator BMI</h1>
        <p>Hitung Indeks Massa Tubuh Anda</p>
    </div>

    <form method="POST" action="">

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

        <button type="submit">Kalkulasi</button>

    </form>

    <?php if ($message): ?>
        <div class="result error">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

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

    <div class="info">
        <h3>Kategori Nilai BMI</h3>
        <p>Dibawah 18.5 : Dibawah Berat Badan Normal</p>
        <p>18.5 - 24.9 : Berat Normal</p>
        <p>25 - 29.9 : Kelebihan Berat Badan</p>
        <p>30 keatas : Obesitas</p>
    </div>

</div>

</body>
</html>
