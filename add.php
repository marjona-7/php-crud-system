<a href="./">Bosh sahifa</a>

<?php if (isset($_GET['success']) && $_GET['success'] == 1) : ?>
    <p style='color: green'> Talaba muvaffaqiyatli saqlandi! </p>
    <a href="./add.php">
        <button>Yangi talaba qo'shish</button>
    </a>
<?php else : ?>
    <form action="" method="post">
        <input type="text" name="ism" placeholder="Ism">
        <input type="text" name="familya" placeholder="Familya">
        <input type="text" name="yosh" placeholder="Yosh">
        <select name="yunalish">
            <option value="" disabled selected>--Tanlang--</option>
            <option value="AT">Axborot texnologiyalari</option>
            <option value="DI">Dasturiy injiniring</option>
            <option value="AI">Sun'iy intellekt</option>
        </select>
        <button type="submit">Qo'shish</button>
    </form>
<?php endif;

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

    if (file_exists('student.json')) {
        $barcha_talabalar = json_decode(file_get_contents('student.json'), true) ?? [];
    } else {
        $barcha_talabalar = [];
    }

    $barcha_talabalar[] = [
        'id' => uniqid(),
        'ism' => $ism,
        'familya' => $familya,
        'yosh' => $yosh,
        'yunalish' => $yunalish,
    ];

    if (file_put_contents('student.json', json_encode($barcha_talabalar))) {
        header("Location: ./add.php?success=1");
        exit;
    } else {
        echo "<p style='color: red'> Talabani saqlashda xatolik! </p>";
        exit;
    }
}
