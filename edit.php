<a href="./">Bosh sahifa</a>

<?php

$talaba_id = $_GET['id'] ?? null;

if (file_exists('student.json')) {
    $barcha_talabalar = json_decode(file_get_contents('student.json'), true) ?? [];
} else {
    $barcha_talabalar = [];
}

$hozirgiTalaba = null;

foreach ($barcha_talabalar as $i => $talaba) {
    if ($talaba_id == $talaba['id']) {
        $hozirgiTalaba = $talaba;
        $talaba_index = $i;
        break;
    }
}

if ($hozirgiTalaba) : ?>

    <form action="" method="post">
        <input type="text" name="ism" placeholder="Ism" value="<?= $hozirgiTalaba['ism'] ?>">
        <input type="text" name="familya" placeholder="Familya" value="<?= $hozirgiTalaba['familya'] ?>">
        <input type="text" name="yosh" placeholder="Yosh" value="<?= $hozirgiTalaba['yosh'] ?>">
        <select name="yunalish">
            <option value="" disabled>--Tanlang--</option>

            <option value="AT"
                <?= $hozirgiTalaba['yunalish'] == 'AT' ? 'selected' : '' ?>>
                Axborot texnologiyalari
            </option>

            <option value="DI"
                <?= $hozirgiTalaba['yunalish'] == 'DI' ? 'selected' : '' ?>>
                Dasturiy injiniring
            </option>

            <option value="AI"
                <?= $hozirgiTalaba['yunalish'] == 'AI' ? 'selected' : '' ?>>
                Sun'iy intellekt
            </option>
        </select>
        <button type="submit">Tahrirlash</button>
    </form>

<?php else : ?>
    <p style='color: red'> Bunaqa talaba mavjud emas! </p>
<?php endif ?>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['ism'])) {
        echo "<p style='color: red'> Ism maydonini kiriting! </p>";
        exit;
    }

    if (empty($_POST['familya'])) {
        echo "<p style='color: red'> Familya maydonini kiriting! </p>";
        exit;
    }

    if (empty($_POST['yosh'])) {
        echo "<p style='color: red'> Yosh maydonini kiriting! </p>";
        exit;
    }

    if (empty($_POST['yunalish'])) {
        echo "<p style='color: red'> Yunalish maydonini kiriting! </p>";
        exit;
    }

    $ism = $_POST['ism'];
    $familya = $_POST['familya'];
    $yosh = $_POST['yosh'];
    $yunalish = $_POST['yunalish'];

    $barcha_talabalar[$talaba_index]['ism'] = $ism;
    $barcha_talabalar[$talaba_index]['familya'] = $familya;
    $barcha_talabalar[$talaba_index]['yosh'] = $yosh;
    $barcha_talabalar[$talaba_index]['yunalish'] = $yunalish;

    if (file_put_contents('student.json', json_encode($barcha_talabalar))) {
        header("Location: ./edit.php?id=$talaba_id");
        exit;
    } else {
        echo "<p style='color: red'> Talabani tahrirlashda xatolik! </p>";
        exit;
    }
}
