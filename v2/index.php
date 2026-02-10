<?php
$pdo = new PDO("mysql:host=localhost;dbname=kl_school;charset=utf8", "root", "");

// --- HOZZÁADÁS ---
if (isset($_POST['add-subject'])) {
    $stmt = $pdo->prepare("INSERT INTO subjects (name) VALUES (:name)");
    $stmt->execute(['name' => $_POST['name']]);
}

// --- MÓDOSÍTÁS ---
if (isset($_POST['update-subject'])) {
    $stmt = $pdo->prepare("UPDATE subjects SET name = :name WHERE id = :id");
    $stmt->execute([
        'name' => $_POST['name'],
        'id' => $_POST['id']
    ]);
}

// --- TÖRLÉS ---
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = :id");
    $stmt->execute(['id' => $_GET['delete']]);
}

// --- LISTÁZÁS ---
$stmt = $pdo->query("SELECT * FROM subjects ORDER BY id DESC");
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Tantárgyak</h1>

<p><a href="add-subject-form.php">
    Új tantárgy hozzáadása</a></p>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Név</th>
        <th>Műveletek</th>
    </tr>

    <?php foreach ($subjects as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['name'] ?></td>
            <td>
                <a href="edit-subject-form.php?id=
                    <?= $s['id'] ?>">Módosítás</a>
                |
                <a href="index.php?delete=<?= $s['id'] ?>"
                   onclick="return confirm('Biztos törlöd?')">Törlés</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
