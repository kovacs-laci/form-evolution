<?php
$pdo = new PDO(
    "mysql:host=localhost;
    dbname=kl_school;
    charset=utf8", 
    "root", ""
);

$id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT * FROM subjects WHERE id = :id");
$stmt->execute(['id' => $id]);
$subject = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h1>Tantárgy módosítása</h1>

<form method="post" action="index.php">
    <input type="hidden" name="id" value=
        "<?= $subject['id'] ?>">

    <label>Új név:</label><br>
    <input type="text" name="name" value=
        "<?= $subject['name'] ?>"><br><br>

    <button type="submit" name="update-subject">
        Mentés</button>
</form>

<p><a href="index.php">Vissza a listához</a></p>
