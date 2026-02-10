<?php
require_once "controllers/SubjectController.php";
require_once "views/HomeView.php";


class Router
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function handle(string $view): void
    {
        switch ($view) {

            case 'subjects':
            case 'add-subject':
            case 'edit-subject':
                $controller = new SubjectController($this->pdo);
                $controller->handleRequest($view);
                break;

            default:
                HomeView::render();
        }
    }
}
