<?php
$pdo = new PDO("mysql:host=localhost;dbname=school;charset=utf8", "root", "");

// Tantárgy hozzáadása
if (isset($_POST['add-subject'])) {
    $name = $_POST['name'];
    $stmt = $pdo->prepare("INSERT INTO subjects (name) VALUES (:name)");
    $stmt->execute(['name' => $name]);
}

// Tantárgy módosítása
if (isset($_POST['update-subject'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $stmt = $pdo->prepare("UPDATE subjects SET name = :name WHERE id = :id");
    $stmt->execute(['name' => $name, 'id' => $id]);
}

// Tantárgy törlése
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

// Listázás
$stmt = $pdo->query("SELECT * FROM subjects ORDER BY id DESC");
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="post">
    <input type="text" name="name" placeholder="Tantárgy neve">
    <button type="submit" name="add-subject">Hozzáadás</button>
</form>

<table>
<?php foreach ($subjects as $s): ?>
    <tr>
        <td><?= $s['name'] ?></td>
        <td>
            <form method="post">
                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                <input type="text" name="name" value="<?= $s['name'] ?>">
                <button type="submit" name="update-subject">Módosítás</button>
            </form>

            <a href="?delete=<?= $s['id'] ?>">Törlés</a>
        </td>
    </tr>
<?php endforeach; ?>
</table>
