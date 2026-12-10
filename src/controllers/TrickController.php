<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\TrickRepository;

final class TrickController extends AppController
{
    private TrickRepository $trickRepository;

    public function __construct()
    {
        $this->trickRepository = new TrickRepository();
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $discipline = trim((string) ($_GET['discipline'] ?? 'all'));
        $difficulties = isset($_GET['difficulty']) && is_array($_GET['difficulty'])
            ? array_values(array_filter($_GET['difficulty'], 'is_string'))
            : [];
        $statuses = isset($_GET['status']) && is_array($_GET['status'])
            ? array_values(array_filter($_GET['status'], 'is_string'))
            : [];
        $sort = trim((string) ($_GET['sort'] ?? 'recommended'));

        $tricks = $this->trickRepository->filter(
            $search,
            $discipline,
            $difficulties,
            $statuses,
            $sort
        );

        $allTricks = $this->trickRepository->findAll();

        $this->render('tricks', [
            'pageTitle' => 'Tricks - BladeCrew',
            'tricks' => $tricks,
            'totalTricksCount' => count($allTricks),
            'filters' => [
                'q' => $search,
                'discipline' => $discipline,
                'difficulty' => $difficulties,
                'status' => $statuses,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(int $id): void
    {
        $trick = $this->trickRepository->findById($id);

        if ($trick === null) {
            (new DefaultController())->notFound();
            return;
        }

        $relatedTricks = $this->trickRepository->findRelated($id, 2);

        $this->render('trick', [
            'pageTitle' => $trick->getName() . ' - BladeCrew',
            'trick' => $trick,
            'relatedTricks' => $relatedTricks,
        ]);
    }
}