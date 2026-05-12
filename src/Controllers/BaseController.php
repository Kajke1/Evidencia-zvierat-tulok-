<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Session;
use App\Helpers\Helper;


abstract class BaseController
{
    protected function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $templatePath = __DIR__ . '/../../templates/' . $template . '.php';
        if (!file_exists($templatePath)) {
            throw new \RuntimeException("Template '{$template}' not found.");
        }
        require $templatePath;
    }

    protected function redirect(string $url): never
    {
        Helper::redirect($url);
    }

    protected function requireLogin(): void
    {
        if (!Session::isLoggedIn()) {
            $this->redirect('/utulok/public/admin/login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        $user = Session::currentUser();
        if ($user['role'] !== 'admin') {
            Session::flash('error', 'Nemáte oprávnenie na túto akciu.');
            $this->redirect('/utulok/public/admin');
        }
    }

    protected function jsonResponse(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!Helper::verifyCsrf($token)) {
            http_response_code(403);
            die('CSRF token mismatch');
        }
    }

    protected function getPost(string $key, mixed $default = ''): mixed
    {
        return $_POST[$key] ?? $default;
    }

    protected function getGet(string $key, mixed $default = ''): mixed
    {
        return $_GET[$key] ?? $default;
    }
}
