<?php
$pdo = new PDO("mysql:host=localhost;dbname=kl_school;charset=utf8", "root", "");


// POST műveletek feldolgozása

if (isset($_POST['add-subject'])) {
    $stmt = $pdo->prepare("INSERT INTO subjects (name) VALUES (:name)");
    $stmt->execute(['name' => $_POST['name']]);
    header("Location: index.php?page=subjects");
    exit;
}

if (isset($_POST['update-subject'])) {
    $stmt = $pdo->prepare("UPDATE subjects SET name = :name WHERE id = :id");
    $stmt->execute([
        'name' => $_POST['name'],
        'id' => $_POST['id']
    ]);
    header("Location: index.php?page=subjects");
    exit;
}


// GET törlés
if (isset($_GET['delete-subject'])) {
    $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = :id");
    $stmt->execute(['id' => $_GET['delete']]);
    header("Location: index.php?page=subjects");
    exit;
}


// Router logika
$page = $_GET['page'] ?? 'home';


// Menü
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Iskolai nyilvántartó rendszer</title>
</head>
<body>

<nav>
    <a href="index.php?page=home">Kezdőlap</a> |
    <a href="index.php?page=subjects">Tantárgyak</a> |
    <a href="#">Osztályok (hamarosan)</a>
</nav>

<hr>

<?php


// Nézet betöltése
switch ($page) {

    case 'subjects':
        $stmt = $pdo->query("SELECT * FROM subjects ORDER BY id DESC");
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include 'views/subjects/list.php';
        break;

    case 'add-subject':
        include 'views/subjects/add.php';
        break;

    case 'edit-subject':
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM subjects WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $subject = $stmt->fetch(PDO::FETCH_ASSOC);
        include 'views/subjects/edit.php';
        break;

    default:
        include 'views/home.php';
}

?>

<hr>
<footer>
    <p>Iskolai nyilvántartó rendszer &copy; 2026</p>
</footer>

</body>
</html>
