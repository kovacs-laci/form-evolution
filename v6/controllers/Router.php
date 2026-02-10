<?php

class Router
{
    private PDO $pdo;
    private SubjectModel $subjectModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->subjectModel = new SubjectModel($pdo);
    }

    public function handle(string $view): void
    {
        switch ($view) {

            case 'subjects':
                $subjects = $this->subjectModel->getAll();
                SubjectView::list($subjects);
                break;

            case 'add-subject':
                SubjectView::addForm();
                break;

            case 'edit-subject':
                $id = $_GET['id'] ?? null;
                $subject = $this->subjectModel->find($id);
                SubjectView::editForm($subject);
                break;

            default:
                HomeView::render();
        }
    }
}
