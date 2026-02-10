<?php
require_once "views/LayoutView.php";
require_once "views/HomeView.php";
require_once "views/SubjectView.php";

$pdo = new PDO("mysql:host=localhost;dbname=kl_school;charset=utf8", "root", "");

// --- POST feldolgozás ---
if (isset($_POST['add-subject'])) {
    $stmt = $pdo->prepare("INSERT INTO subjects (name) VALUES (:name)");
    $stmt->execute(['name' => $_POST['name']]);
    header("Location: index.php?view=subjects");
    exit;
}

if (isset($_POST['update-subject'])) {
    $stmt = $pdo->prepare("UPDATE subjects 
        SET name = :name WHERE id = :id");
    $stmt->execute([
        'name' => $_POST['name'],
        'id' => $_POST['id']
    ]);
    header("Location: index.php?view=subjects");
    exit;
}

// --- GET törlés ---
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = :id");
    $stmt->execute(['id' => $_GET['delete']]);
    header("Location: index.php?view=subjects");
    exit;
}

// --- Router ---
$view = $_GET['view'] ?? 'home';

// --- Layout kezdete ---
LayoutView::head();
LayoutView::menu();

// --- Nézetek ---
switch ($view) {

    case 'subjects':
        $stmt = $pdo->query("SELECT * FROM subjects ORDER BY name");
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        SubjectView::list($subjects);
        break;

    case 'add-subject':
        SubjectView::addForm();
        break;

    case 'edit-subject':
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM subjects WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $subject = $stmt->fetch(PDO::FETCH_ASSOC);
        SubjectView::editForm($subject);
        break;

    default:
        HomeView::render();
}

// --- Layout vége ---
LayoutView::footer();
