<?php
declare(strict_types=1);

class RoutesController
{
    // ruta principal
    public function index(): void
    {
        // desde controllers/ hacia routes/
        require __DIR__ . '/../routes/routes.php';
    }
}

