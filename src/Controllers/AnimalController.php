<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Session;
use App\Models\AnimalModel;
use App\Models\SpeciesModel;

class AnimalController extends BaseController
{
    private AnimalModel $animalModel;
    private SpeciesModel $speciesModel;

    public function __construct()
    {
        $this->animalModel  = new AnimalModel();
        $this->speciesModel = new SpeciesModel();
    }

    public function index(): void
    {
        $this->requireLogin();
        $animals = $this->animalModel->findAll([], 100, 0);
        $this->render('admin/animals/index', compact('animals'));
    }

    public function create(): void
    {
        $this->requireLogin();
        $species = $this->speciesModel->findAll();
        $this->render('admin/animals/form', ['animal' => null, 'species' => $species]);
    }

    public function store(): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $data   = $this->collectFormData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $species = $this->speciesModel->findAll();
            $this->render('admin/animals/form', ['animal' => $data, 'species' => $species, 'errors' => $errors]);
            return;
        }

        $data['created_by'] = Session::currentUser()['id'];
        $this->animalModel->create($data);

        Session::flash('success', 'Zviera bolo úspešne pridané.');
        $this->redirect('/PROJEKT_PHP/admin/zvierata');
    }

    public function edit(string $id): void
    {
        $this->requireLogin();
        $animal = $this->animalModel->findById((int) $id);
        if (!$animal) {
            Session::flash('error', 'Zviera nebolo nájdené.');
            $this->redirect('/PROJEKT_PHP/admin/zvierata');
        }
        $species = $this->speciesModel->findAll();
        $this->render('admin/animals/form', compact('animal', 'species'));
    }

    public function update(string $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $data   = $this->collectFormData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $species = $this->speciesModel->findAll();
            $data['id'] = (int) $id;
            $this->render('admin/animals/form', ['animal' => $data, 'species' => $species, 'errors' => $errors]);
            return;
        }

        $this->animalModel->update((int) $id, $data);
        Session::flash('success', 'Zviera bolo aktualizované.');
        $this->redirect('/PROJEKT_PHP/admin/zvierata');
    }

    public function delete(string $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $this->animalModel->delete((int) $id);
        Session::flash('success', 'Zviera bolo vymazané.');
        $this->redirect('/PROJEKT_PHP/admin/zvierata');
    }

    private function collectFormData(): array
    {
        return [
            'name'          => trim($this->getPost('name')),
            'species_id'    => (int) $this->getPost('species_id'),
            'breed'         => trim($this->getPost('breed')),
            'age_years'     => (int) $this->getPost('age_years', 0),
            'age_months'    => (int) $this->getPost('age_months', 0),
            'gender'        => $this->getPost('gender', 'unknown'),
            'size'          => $this->getPost('size', 'medium'),
            'color'         => trim($this->getPost('color')),
            'description'   => trim($this->getPost('description')),
            'health_status' => $this->getPost('health_status', 'healthy'),
            'vaccinated'    => $this->getPost('vaccinated', 0),
            'neutered'      => $this->getPost('neutered', 0),
            'microchipped'  => $this->getPost('microchipped', 0),
            'status'        => $this->getPost('status', 'available'),
            'intake_date'   => $this->getPost('intake_date'),
            'photo'         => trim($this->getPost('photo')),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['name']))        $errors[] = 'Meno zvieraťa je povinné.';
        if (empty($data['species_id']))  $errors[] = 'Druh zvieraťa je povinný.';
        if (empty($data['intake_date'])) $errors[] = 'Dátum príjmu je povinný.';
        return $errors;
    }
}