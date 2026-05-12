<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Session;
use App\Models\PostModel;

class PostController extends BaseController
{
    private PostModel $postModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
    }

    public function index(): void
    {
        $this->requireLogin();
        $posts = $this->postModel->findAll();
        $this->render('admin/posts/index', compact('posts'));
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->render('admin/posts/form', ['post' => null]);
    }

    public function store(): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $data   = $this->collectFormData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->render('admin/posts/form', ['post' => $data, 'errors' => $errors]);
            return;
        }

        $data['author_id'] = Session::currentUser()['id'];
        $this->postModel->create($data);

        Session::flash('success', 'Príspevok bol pridaný.');
        $this->redirect('/PROJEKT_PHP/admin/novinky');
    }

    public function edit(string $id): void
    {
        $this->requireLogin();
        $post = $this->postModel->findById((int) $id);
        if (!$post) {
            Session::flash('error', 'Príspevok nebol nájdený.');
            $this->redirect('/PROJEKT_PHP/admin/novinky');
        }
        $this->render('admin/posts/form', compact('post'));
    }

    public function update(string $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $data   = $this->collectFormData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $data['id'] = (int) $id;
            $this->render('admin/posts/form', ['post' => $data, 'errors' => $errors]);
            return;
        }

        $this->postModel->update((int) $id, $data);
        Session::flash('success', 'Príspevok bol aktualizovaný.');
        $this->redirect('/PROJEKT_PHP/admin/novinky');
    }

    public function delete(string $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();
        $this->postModel->delete((int) $id);
        Session::flash('success', 'Príspevok bol vymazaný.');
        $this->redirect('/PROJEKT_PHP/admin/novinky');
    }

    private function collectFormData(): array
    {
        return [
            'title'     => trim($this->getPost('title')),
            'excerpt'   => trim($this->getPost('excerpt')),
            'content'   => trim($this->getPost('content')),
            'published' => $this->getPost('published', 0),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['title']))   $errors[] = 'Nadpis je povinný.';
        if (empty($data['content'])) $errors[] = 'Obsah je povinný.';
        return $errors;
    }
}