<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $talaba_id = $_POST['id'] ?? null;

    if (file_exists('student.json')) {
        $barcha_talabalar = json_decode(file_get_contents('student.json'), true) ?? [];
    } else {
        $barcha_talabalar = [];
    }

    $hozirgiTalaba = null;

    foreach ($barcha_talabalar as $i => $talaba) {
        if ($talaba_id == $talaba['id']) {
            unset($barcha_talabalar[$i]);
            break;
        }
    }

    $barcha_talabalar = array_values($barcha_talabalar);

    if (file_put_contents('student.json', json_encode($barcha_talabalar))) {
        header("Location: ./");
        exit;
    } else {
        echo "<p style='color: red'> O'chirishda xatolik! </p>";
        exit;
    }
}
