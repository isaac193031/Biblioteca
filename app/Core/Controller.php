<?php

namespace App\Core;

class Controller
{
    protected function view(string $view, array $data): void
    {
        extract($data);
        require __DIR__ . '/../Views/layout/header.php';
        require __DIR__ . '/../Views/' . $view . '.php';
        require __DIR__ . '/../Views/layout/footer.php';
    }
    protected function redirect(string $to): void
    {
        header("Location: {$to}");
        exit();
    }
}