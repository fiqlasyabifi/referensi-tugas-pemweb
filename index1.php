<!-- Nama: Fiqla Syabifi
NIM: 1519624003 -->

<?php
echo "Nama: Fiqla Syabifi<br>";
echo "NIM: 1519624003<br>";
echo "<br>";

function validatePassword($password) {
    // Minimal Panjang PW
    if (strlen($password) < 8) {
        return "TOO_SHORT";
    }

    // Validasi Spasi
    if (preg_match('/\s/', $password)) {
        return "CONTAINS_SPACE";
    }

    // Validasi Huruf Kapital
    if (!preg_match('/[A-Z]/', $password)) {
        return "UPPERCASE_NEEDED";
    }

    // Validasi Huruf Kecil
    if (!preg_match('/[a-z]/', $password)) {
        return "LOWERCASE_NEEDED";
    }

    // Validasi Angka
    if (!preg_match('/[0-9]/', $password)) {
        return "DIGIT_NEEDED";
    }

    // Kalo Lolos
    return "VALID ^v^";
}

//set pw
$password = "Hailasya75";
$result = validatePassword($password);

echo "Hasil Validasi: $result\n";
?>
