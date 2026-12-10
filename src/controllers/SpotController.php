<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\SpotRepository;

final class SpotController extends AppController
{
    private SpotRepository $spotRepository;

    public function __construct()
    {
        $this->spotRepository = new SpotRepository();
    }

    public function index(): void
    {
        $cityQuery = trim((string) ($_GET['city'] ?? ''));
        $discipline = trim((string) ($_GET['discipline'] ?? 'all'));
        $addedSuccess = isset($_GET['added']) && $_GET['added'] === '1';

        $spots = $this->spotRepository->findAll($cityQuery, $discipline);

        $this->render('spotfinder', [
            'pageTitle' => 'SpotFinder - BladeCrew',
            'spots' => $spots,
            'cityQuery' => $cityQuery,
            'activeDiscipline' => $discipline,
            'addedSuccess' => $addedSuccess,
            'errors' => [],
            'old' => [],
        ]);
    }

    public function store(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $location = trim((string) ($_POST['location'] ?? ''));
        $disciplines = trim((string) ($_POST['disciplines'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        $errors = [];

        if ($name === '' || mb_strlen($name) < 3) {
            $errors['name'] = 'Spot name is required (at least 3 characters).';
        }

        if ($location === '' || mb_strlen($location) < 3) {
            $errors['location'] = 'Location / district is required (at least 3 characters).';
        }

        $allowedDisciplines = ['Slalom', 'Freeride', 'Aggressive', 'Slalom · Freeride', 'Aggressive · Freeride'];
        if (!in_array($disciplines, $allowedDisciplines, true)) {
            $errors['disciplines'] = 'Please select a valid discipline from the list.';
        }

        if ($description === '' || mb_strlen($description) < 10) {
            $errors['description'] = 'Description must be at least 10 characters long.';
        }

        if ($errors !== []) {
            http_response_code(422);
            $spots = $this->spotRepository->findAll();

            $this->render('spotfinder', [
                'pageTitle' => 'SpotFinder - BladeCrew',
                'spots' => $spots,
                'cityQuery' => '',
                'activeDiscipline' => 'all',
                'addedSuccess' => false,
                'errors' => $errors,
                'old' => [
                    'name' => $name,
                    'location' => $location,
                    'disciplines' => $disciplines,
                    'description' => $description,
                ],
            ]);
            return;
        }

        $this->spotRepository->add($name, $location, $disciplines, $description);

        header('Location: /spotfinder?added=1');
        exit;
    }
}