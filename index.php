<?php
include 'encrypt.php';
include 'decrypt.php';

$text = "";
$result = "";
$type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $text = $_POST['text'];

    if (isset($_POST['encrypt'])) {
        $result = triEn($text);
        $type = "encrypt";
    }
    if (isset($_POST['decrypt'])) {
        $result = triDec($text);
        $type = "decrypt";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Keamanan Sistem Informasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Algoritma TriCrypt-7</h1>
            <p class="subtitle">
                Implementasi Algoritma Kriptografi Sederhana
            </p>
            <form method="POST">
                <label>Masukkan Teks</label>
                <textarea
                    name="text"
                    rows="5"
                    required><?= htmlspecialchars($text) ?></textarea>
                <div class="button-group">
                    <button type="submit" name="encrypt">
                        Enkripsi
                    </button>
                    <button type="submit" name="decrypt">
                        Dekripsi
                    </button>
                </div>
            </form>
            <?php if ($result !== ""): ?>
                <div class="result-box">
                    <h3>
                        <?= $type == "encrypt"
                            ? "Hasil Enkripsi"
                            : "Hasil Dekripsi" ?>
                    </h3>
                    <p><?= htmlspecialchars($result) ?></p>
                    <button
                        class="copy-btn"
                        onclick='copyText(<?= json_encode($result) ?>)'>
                        Copy
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function copyText(text) {
            navigator.clipboard.writeText(text);
            alert("Copied!");
        }
    </script>
</body>
</html>