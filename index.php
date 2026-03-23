<?php
$url = "";
$valasz = "";

if (isset($_GET["gomb"])) {
    $tag = $_GET["tag"];
    $url = "http://195.199.190.233/kv/api.php?cmd=get&tag=" . $tag;
    $valasz = file_get_contents($url);
}
?>

<?php
$set_url = "";
$set_valasz = "";

if (isset($_GET["set_submit"])) {
    $tag = $_GET["set_tag"];
    $val = $_GET["set_val"];

    $set_url = "http://195.199.190.233/kv/api.php?cmd=set&tag=" . $tag . "&val=" . $val;
    $set_valasz = file_get_contents($set_url);
}
?>


<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Mini minta 2</title>
</head>
<body>

<form method="get">
    <input type="text" name="tag">
    <button type="submit" name="gomb">Lekérdezés</button>
</form>
<p>URL: <?php echo $url; ?></p>
<p>Válasz: <?php echo $valasz; ?></p>

<form method="get">
    <input type="text" name="set_tag">
    <input type="text" name="set_val">
    <button type="submit" name="set_submit">Küldés</button>
</form>



<p>URL_set: <?php echo $set_url; ?></p>
<p>Válasz_set: <?php echo $set_valasz; ?></p>
</body>
</html>

