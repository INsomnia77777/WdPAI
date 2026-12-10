<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Spot;

final class SpotRepository
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['custom_spots'])) {
            $_SESSION['custom_spots'] = [];
        }
    }

    /** @return Spot[] */
    public function findAll(string $cityQuery = '', string $discipline = 'all'): array
    {
        $defaultSpots = [
            new Spot(
                1,
                'Bercy Skatepark',
                '12th arrondissement · 1.2 km',
                4.8,
                124,
                'Aggressive · Freeride',
                true,
                'Ledges, rails, and room to roll. A local favorite under the Bercy metro line.'
            ),
            new Spot(
                2,
                'Place de la Bastille',
                '11th arrondissement · 2.4 km',
                4.6,
                89,
                'Slalom · Freeride',
                true,
                'Wide smooth stone plaza ideal for slalom cone lines and evening group sessions.'
            ),
            new Spot(
                3,
                'Quai de la Gare',
                '13th arrondissement · 1.6 km',
                4.7,
                62,
                'Freeride · Slalom',
                true,
                'Long riverside flatground stretch with smooth concrete and zero car traffic.'
            ),
            new Spot(
                4,
                'Espace glisse de Paris',
                '18th arrondissement · 6.1 km',
                4.9,
                203,
                'Aggressive',
                true,
                'Covered concrete skatepark with bowls, ledges, and rails for rainy days.'
            ),
        ];

        $customSpots = [];
        foreach ($_SESSION['custom_spots'] as $item) {
            $customSpots[] = new Spot(
                (int) $item['id'],
                (string) $item['name'],
                (string) $item['location'],
                5.0,
                1,
                (string) $item['disciplines'],
                true,
                (string) $item['description']
            );
        }

        $allSpots = array_merge($customSpots, $defaultSpots);

        return array_values(array_filter($allSpots, static function (Spot $spot) use ($cityQuery, $discipline): bool {
            if ($cityQuery !== '') {
                $haystack = mb_strtolower($spot->getName() . ' ' . $spot->getLocation());
                if (!str_contains($haystack, mb_strtolower($cityQuery))) {
                    return false;
                }
            }

            if ($discipline !== '' && strtolower($discipline) !== 'all') {
                if (!str_contains(mb_strtolower($spot->getDisciplines()), mb_strtolower($discipline))) {
                    return false;
                }
            }

            return true;
        }));
    }

    public function add(string $name, string $location, string $disciplines, string $description): void
    {
        $nextId = 100 + count($_SESSION['custom_spots']) + 1;

        $_SESSION['custom_spots'][] = [
            'id' => $nextId,
            'name' => $name,
            'location' => $location,
            'disciplines' => $disciplines,
            'description' => $description,
        ];
    }
}