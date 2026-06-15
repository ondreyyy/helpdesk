<?php
$file = "zavady.json";
$data = file_exists($file) ? file_get_contents($file) : "[]";
$zavady = json_decode($data, true);

if (!is_array($zavady)) {
    $zavady = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin - závady</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Seznam závad</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Datum</th>
        <th>Jméno</th>
        <th>Učebna</th>
        <th>PC</th>
        <th>Typ</th>
        <th>Popis</th>
        <th>Priorita</th>
        <th>Stav</th>
    </tr>

    <?php foreach ($zavady as $z): ?>
        <tr class="<?= ($z["priorita"] === "Vysoká") ? "high" : "" ?>">
            <td><?= $z["id"] ?></td>
            <td><?= $z["datum"] ?></td>
            <td><?= $z["jmeno"] ?></td>
            <td><?= $z["ucebna"] ?></td>
            <td><?= $z["pc"] ?></td>
            <td><?= $z["typ"] ?></td>
            <td><?= $z["popis"] ?></td>
            <td><?= $z["priorita"] ?></td>
            <td><?= $z["stav"] ?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>