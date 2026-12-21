<?php
/** Base Controller: render view, redirect, flash message, helper input. */
abstract class Controller
{
    protected function view(string $view, array $viewData = [], string $layout = 'main'): void
    {
        $viewFile = ROOT_PATH . "/resources/views/{$view}.php";
        if (!is_file($viewFile)) abort(500, "View {$view} tidak ditemukan.");

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        extract($viewData, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require ROOT_PATH . "/resources/views/layouts/{$layout}.php";
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function input(string $key, string $default = ''): string
    {
        return trim((string)($_POST[$key] ?? $default));
    }
}
