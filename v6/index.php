<?php
require_once "views/LayoutView.php";
require_once "views/HomeView.php";
require_once "views/SubjectView.php";
require_once "models/SubjectModel.php";
require_once "controllers/Router.php";

$pdo = new PDO("mysql:host=localhost;dbname=kl_school;charset=utf8", "root", "");

// --- POST feldolgozás
if (isset($_POST['add-subject'])) {
    $model = new SubjectModel($pdo);
    $model->create($_POST['name']);
    header("Location: index.php?view=subjects");
    exit;
}

if (isset($_POST['update-subject'])) {
    $model = new SubjectModel($pdo);
    $model->update($_POST['id'], $_POST['name']);
    header("Location: index.php?view=subjects");
    exit;
}

// --- GET törlés 
if (isset($_GET['delete'])) {
    $model = new SubjectModel($pdo);
    $model->delete($_GET['delete']);
    header("Location: index.php?view=subjects");
    exit;
}

// --- Router ---
$view = $_GET['view'] ?? 'home';
$router = new Router($pdo);

// --- Layout kezdete ---
LayoutView::head();
LayoutView::menu();

// --- Nézet meghívása ---
$router->handle($view);

// --- Layout vége ---
LayoutView::footer();
