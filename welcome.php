<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>

<?php
$nome = $_GET['nome'];
$cognome = $_GET['cognome'];
$professione = $_GET['professione'];

echo "Benvenuto $nome $cognome <br> $professione";
?>

</body>
</html>