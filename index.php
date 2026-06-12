<a href="./add.php">Talaba qo'shish</a>

<?php
if (file_exists('student.json')) {
    $barcha_talabalar = json_decode(file_get_contents('student.json'), true) ?? [];
} else {
    $barcha_talabalar = [];
}
?>

<style>
    table {
        width: 80%;
    }

    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>

<table>
    <tr>
        <th>
            №
        </th>
        <th>
            Ism
        </th>
        <th>
            Familya
        </th>
        <th>
            Yosh
        </th>
        <th>
            Yo'nalish
        </th>
        <th>
            Amallar
        </th>
    </tr>

    <?php foreach ($barcha_talabalar as $i => $talaba) : ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $talaba['ism'] ?></td>
            <td><?= $talaba['familya'] ?></td>
            <td><?= $talaba['yosh'] ?></td>
            <td><?= $talaba['yunalish'] ?></td>
            <td>
                <a href="./edit.php?id=<?= $talaba['id'] ?>">
                    <button>Edit</button>
                </a>
                <form action="./delete.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $talaba['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
</table>