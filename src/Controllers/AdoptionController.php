<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Session;
use App\Models\AdoptionModel;
use App\Models\AnimalModel;

class AdoptionController extends BaseController
{
    private AdoptionModel $adoptionModel;
    private AnimalModel $animalModel;

    public function __construct()
    {
        $this->adoptionModel = new AdoptionModel();
        $this->animalModel   = new AnimalModel();
    }

    public function index(): void
    {
        $this->requireLogin();
        $filter    = $this->getGet('status', '');
        $filters   = $filter ? ['status' => $filter] : [];
        $adoptions = $this->adoptionModel->findAll($filters);
        $this->render('admin/adoptions/index', compact('adoptions', 'filter'));
    }

    public function show(string $id): void
    {
        $this->requireLogin();
        $adoption = $this->adoptionModel->findById((int) $id);
        if (!$adoption) {
            Session::flash('error', 'Žiadosť nebola nájdená.');
            $this->redirect('/PROJEKT_PHP/admin/adopcie');
        }
        $this->render('admin/adoptions/show', compact('adoption'));
    }

    public function updateStatus(string $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $status = $this->getPost('status');
        $allowed = ['pending', 'approved', 'rejected', 'completed'];
        if (!in_array($status, $allowed, true)) {
            Session::flash('error', 'Neplatný stav.');
            $this->redirect('/PROJEKT_PHP/admin/adopcie');
        }

        $userId = Session::currentUser()['id'];
        $this->adoptionModel->updateStatus((int) $id, $status, (int) $userId);

        $adoption = $this->adoptionModel->findById((int) $id);
        if ($adoption) {
            if ($status === 'completed') {
                $this->animalModel->update((int) $adoption['animal_id'], array_merge(
                    $this->animalModel->findById((int) $adoption['animal_id']),
                    ['status' => 'adopted']
                ));
            } elseif ($status === 'approved') {
                $animal = $this->animalModel->findById((int) $adoption['animal_id']);
                if ($animal && $animal['status'] === 'available') {
                    $this->animalModel->update((int) $adoption['animal_id'], array_merge(
                        $animal, ['status' => 'reserved']
                    ));
                }
            }
        }

        Session::flash('success', 'Stav žiadosti bol aktualizovaný.');
        $this->redirect('/PROJEKT_PHP/admin/adopcie/' . $id);
    }

    public function delete(string $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();
        $this->adoptionModel->delete((int) $id);
        Session::flash('success', 'Žiadosť bola vymazaná.');
        $this->redirect('/PROJEKT_PHP/admin/adopcie');
    }
}