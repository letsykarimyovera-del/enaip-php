<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Form</title>
</head>
<body>

<h2>Inserisci i tuoi dati</h2>

<form action="welcome.php" method="GET">
    
    Nome:
    <input type="text" name="nome" required>
    <br><br>

    Cognome:
    <input type="text" name="cognome" required>
    <br><br>

    Professione:
    <select name="professione" required>
        <option value="studente">Studente</option>
        <option value="professore">Professore</option>
    </select>
    <br><br>

    <input type="submit" value="Invia">

</form>

</body>
</html>