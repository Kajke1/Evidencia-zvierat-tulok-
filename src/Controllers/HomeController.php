<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AnimalModel;
use App\Models\PostModel;
use App\Models\SpeciesModel;
use App\Models\AdoptionModel;


class HomeController extends BaseController
{
    private AnimalModel $animalModel;
    private PostModel $postModel;
    private SpeciesModel $speciesModel;
    private AdoptionModel $adoptionModel;

    public function __construct()
    {
        $this->animalModel   = new AnimalModel();
        $this->postModel     = new PostModel();
        $this->speciesModel  = new SpeciesModel();
        $this->adoptionModel = new AdoptionModel();
    }

    public function index(): void
    {
        $featured = $this->animalModel->findByStatus('available', 6);
        $posts    = $this->postModel->findPublished(3);
        $stats    = $this->animalModel->getStats();
        $species  = $this->speciesModel->findAll();

        $this->render('home', compact('featured', 'posts', 'stats', 'species'));
    }

    public function animals(): void
    {
        $page     = max(1, (int) $this->getGet('page', 1));
        $perPage  = 9;
        $offset   = ($page - 1) * $perPage;

        $filters = [
            'status'     => $this->getGet('status'),
            'species_id' => $this->getGet('species'),
            'gender'     => $this->getGet('gender'),
            'search'     => $this->getGet('q'),
        ];
        $filters = array_filter($filters, fn($v) => $v !== '');

        $animals  = $this->animalModel->findAll($filters, $perPage, $offset);
        $total    = $this->animalModel->countAll($filters);
        $pages    = (int) ceil($total / $perPage);
        $species  = $this->speciesModel->findAll();

        $this->render('animals', compact('animals', 'total', 'page', 'pages', 'perPage', 'filters', 'species'));
    }

    public function animalDetail(string $id): void
    {
        $animal = $this->animalModel->findById((int) $id);
        if (!$animal) {
            http_response_code(404);
            $this->render('404');
            return;
        }
        $this->render('animal_detail', compact('animal'));
    }

    public function adoptionForm(string $animalId): void
    {
        $animal = $this->animalModel->findById((int) $animalId);
        if (!$animal || $animal['status'] !== 'available') {
            $this->redirect('/utulok/public/zvierata');
        }
        $this->render('adoption_form', compact('animal'));
    }

    public function adoptionSubmit(string $animalId): void
    {
        $this->verifyCsrf();

        $animal = $this->animalModel->findById((int) $animalId);
        if (!$animal) {
            $this->redirect('/utulok/public/zvierata');
        }

        $firstName = trim($this->getPost('first_name'));
        $lastName  = trim($this->getPost('last_name'));
        $email     = trim($this->getPost('email'));
        $phone     = trim($this->getPost('phone'));
        $address   = trim($this->getPost('address'));
        $message   = trim($this->getPost('message'));

        $errors = [];
        if (empty($firstName)) $errors[] = 'Zadajte meno.';
        if (empty($lastName))  $errors[] = 'Zadajte priezvisko.';
        if (empty($email) || !\App\Helpers\Helper::isValidEmail($email)) $errors[] = 'Zadajte platný e-mail.';

        if (!empty($errors)) {
            $this->render('adoption_form', compact('animal', 'errors'));
            return;
        }

        $this->adoptionModel->create([
            'animal_id'  => (int) $animalId,
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $email,
            'phone'      => $phone,
            'address'    => $address,
            'message'    => $message,
        ]);

        $this->render('adoption_success', compact('animal'));
    }

    public function news(): void
    {
        $posts = $this->postModel->findPublished(10);
        $this->render('news', compact('posts'));
    }

    public function newsDetail(string $slug): void
    {
        $post = $this->postModel->findBySlug($slug);
        if (!$post) {
            http_response_code(404);
            $this->render('404');
            return;
        }
        $this->render('news_detail', compact('post'));
    }

    public function contact(): void
    {
        $this->render('contact');
    }

    public function contactSubmit(): void
    {
        $this->verifyCsrf();

        $name    = trim($this->getPost('name'));
        $email   = trim($this->getPost('email'));
        $message = trim($this->getPost('message'));

        $errors = [];
        if (empty($name)) $errors[] = 'Zadajte meno.';
        if (empty($email) || !\App\Helpers\Helper::isValidEmail($email)) $errors[] = 'Zadajte platný e-mail.';
        if (empty($message)) $errors[] = 'Zadajte správu.';

        if (!empty($errors)) {
            $this->render('contact', [
                'errors' => $errors,
                'old'    => ['name' => $name, 'email' => $email, 'message' => $message],
            ]);
            return;
        }

        $this->render('contact', ['success' => true]);
    }
}