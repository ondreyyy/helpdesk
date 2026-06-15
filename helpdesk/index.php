<?php
$file = "zavady.json";
$data = file_exists($file) ? file_get_contents($file) : "[]";
$zavady = json_decode($data, true);

if (!is_array($zavady)) {
    $zavady = [];
}

$chyba = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $jmeno = htmlspecialchars($_POST["jmeno"] ?? "");
    $ucebna = htmlspecialchars($_POST["ucebna"] ?? "");
    $pc = htmlspecialchars($_POST["pc"] ?? "");
    $typ = htmlspecialchars($_POST["typ"] ?? "");
    $popis = htmlspecialchars($_POST["popis"] ?? "");
    $priorita = htmlspecialchars($_POST["priorita"] ?? "");

    // validace
    if (empty($jmeno) || empty($ucebna) || empty($popis)) {
        $chyba = "Zadej jméno, učebnu a popis závady.";
    } else {

        $novaZavada = [
            "id" => time(),
            "datum" => date("d.m.Y H:i"),
            "jmeno" => $jmeno,
            "ucebna" => $ucebna,
            "pc" => $pc,
            "typ" => $typ,
            "popis" => $popis,
            "priorita" => $priorita,
            "stav" => "Nové"
        ];

        $zavady[] = $novaZavada;

        file_put_contents(
            $file,
            json_encode($zavady, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        header("Location: index.php?ok=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Helpdesk</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>





<h1>Hlášení závady</h1>

<?php if (!empty($chyba)) echo "<p class='error'>$chyba</p>"; ?>
<?php if (isset($_GET["ok"])) echo "<p class='ok'>Závada odeslána.</p>"; ?>

<form method="POST">
    <input type="text" name="jmeno" placeholder="Jméno"><br>




    <select name="ucebna">
        <option value="">Učebna</option>
        <option value="307">307</option>
        <option value="310">310</option>
        <option value="312">312</option>
        <option value="313">313</option>
    </select><br>

    <input type="text" name="pc" placeholder="Číslo PC"><br>





    <select name="typ">
        <option value="Hardware">Hardware</option>
        <option value="Software">Software</option>
        <option value="Software">Ostatní</option>
    </select><br>




    <textarea name="popis" placeholder="Popis závady"></textarea><br>

    <div class="radio-group">

        <label class="radio-option">
            <input type="radio" name="priorita" value="Nízká" checked>
            Nízká
        </label>

        <label class="radio-option">
            <input type="radio" name="priorita" value="Vysoká">
            Vysoká
        </label>

        <label class="radio-option">
            <input type="radio" name="priorita" value="Nespěchá">
            Nespěchá
        </label>

    </div>






    <button type="submit">Odeslat</button>
</form>

<a href="admin.php">Admin</a>
<a>(Fakt jsem se snažil)</a>

</body>
</html>