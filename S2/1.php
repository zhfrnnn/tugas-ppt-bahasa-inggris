<?php
$nilai = readline("Masukkan nilai: ");

if ($nilai >= 90) {
    $grade = "A";
} elseif ($nilai >= 83) {
    $grade = "B";
} elseif ($nilai >= 75) {
    $grade = "C";
} elseif ($nilai >= 65) {
    $grade = "D";
} else {
    $grade = "E";
}

echo "Nilai Anda: $nilai\n";
echo "Grade: $grade\n";
?>
