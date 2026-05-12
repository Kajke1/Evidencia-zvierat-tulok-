<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Session;
use App\Models\UserModel;
use App\Models\AnimalModel;
use App\Models\AdoptionModel;
use App\Models\PostModel;


class AdminController extends BaseController
{
    private UserModel $userModel;
    private AnimalModel $animalModel;
    private AdoptionModel $adoptionModel;
    private PostModel $postModel;

    public function __construct()
    {
        $this->userModel     = new UserModel();
        $this->animalModel   = new AnimalModel();
        $this->adoptionModel = new AdoptionModel();
        $this->postModel     = new PostModel();
    }


    public function loginForm(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/PROJEKT_PHP/admin');
        }
        $this->render('admin/login');
    }

    public function loginSubmit(): void
    {
        $this->verifyCsrf();

        $username = trim($this->getPost('username'));
        $password = $this->getPost('password');

        $user = $this->userModel->findByUsername($username);

        if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
            session_regenerate_id(true);
            Session::set('user_id',   $user['id']);
            Session::set('username',  $user['username']);
            Session::set('user_role', $user['role']);

            $redirect = Session::get('redirect_after_login', '/PROJEKT_PHP/admin');
            Session::remove('redirect_after_login');
            $this->redirect($redirect);
        }

        Session::flash('error', 'Nesprávne prihlasovacie údaje.');
        $this->redirect('/PROJEKT_PHP/admin/login');
    }

    public function logout(): void
    {
        Session::destroy();
        $this->redirect('/PROJEKT_PHP/admin/login');
    }


    public function dashboard(): void
    {
        $this->requireLogin();

        $stats            = $this->animalModel->getStats();
        $adoptionStats    = $this->adoptionModel->countByStatus();
        $recentAnimals    = $this->animalModel->findAll([], 5, 0);
        $pendingAdoptions = $this->adoptionModel->findAll(['status' => 'pending']);

        $this->render('admin/dashboard', compact(
            'stats', 'adoptionStats', 'recentAnimals', 'pendingAdoptions'
        ));
    }
}