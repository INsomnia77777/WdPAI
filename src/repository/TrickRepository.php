<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Trick;

final class TrickRepository
{
    /** @return Trick[] */
    public function findAll(): array
    {
        return [
            new Trick(
                1,
                'Cross',
                'Slalom',
                'Beginner',
                Trick::STATUS_MASTERED,
                'Cross is a forward slalom move: your skates cross and uncross as you weave around a line of cones.',
                [
                    ['title' => 'Slalom Cross Step by Step - SkateFresh', 'url' => 'https://www.youtube.com/watch?v=example1'],
                    ['title' => 'Smooth Transitions on Cones - FlowCrew', 'url' => 'https://www.youtube.com/watch?v=example2'],
                    ['title' => 'Common Cross Mistakes - BladeLab', 'url' => 'https://www.youtube.com/watch?v=example3'],
                ],
                [
                    'Look ahead, not down at your skates.',
                    'Keep your knees soft and your upper body calm.',
                    'Practice both crossing directions.',
                    'Wear protective gear and start slowly.',
                ]
            ),
            new Trick(
                2,
                'Powerslide',
                'Freeride',
                'Intermediate',
                Trick::STATUS_LEARNING,
                'A signature urban stopping technique: pivot onto one supporting wheel edge while extending the sliding leg forward.',
                [
                    ['title' => 'Master the Powerslide - Asha Kirkby', 'url' => 'https://www.youtube.com/watch?v=example4'],
                    ['title' => 'Powerslide Entry Drills - UrbanSkating', 'url' => 'https://www.youtube.com/watch?v=example5'],
                ],
                [
                    'Bend the supporting knee deep to lower your center of gravity.',
                    'Keep your weight over the supporting foot, not the sliding skate.',
                    'Practice on smooth asphalt before rough surfaces.',
                ]
            ),
            new Trick(
                3,
                'Soul grind',
                'Aggressive',
                'Intermediate',
                Trick::STATUS_UNLEARNED,
                'The foundational aggressive grind where the back foot locks on the soul plate and the front foot locks on the H-block.',
                [
                    ['title' => 'How to Soul Grind Any Ledge - Acosta', 'url' => 'https://www.youtube.com/watch?v=example6'],
                    ['title' => 'Stall to Grind Progression - ParkCrew', 'url' => 'https://www.youtube.com/watch?v=example7'],
                ],
                [
                    'Learn solid Soul stalls on a low waxed curb first.',
                    'Jump with both feet together rather than stepping onto the ledge.',
                    'Keep shoulders square to the obstacle.',
                ]
            ),
            new Trick(
                4,
                'Nelson',
                'Slalom',
                'Intermediate',
                Trick::STATUS_LEARNING,
                'A fluid slalom combination linking a forward cross with a backward turn around consecutive cones.',
                [
                    ['title' => 'Nelson Tutorial - Slalom Academy', 'url' => 'https://www.youtube.com/watch?v=example8'],
                ],
                [
                    'Control your shoulder rotation during the pivot.',
                    'Maintain an even rhythm across all cones.',
                ]
            ),
            new Trick(
                5,
                'Magic slide',
                'Freeride',
                'Advanced',
                Trick::STATUS_UNLEARNED,
                'A high-speed parallel double-foot slide offering maximum stopping power on steep hills.',
                [
                    ['title' => 'Magic Slide Breakdown - ProFreeride', 'url' => 'https://www.youtube.com/watch?v=example9'],
                ],
                [
                    'Commit to carving hard before initiating the slide.',
                    'Keep your chest upright and arms balanced.',
                ]
            ),
            new Trick(
                6,
                'Royale',
                'Aggressive',
                'Advanced',
                Trick::STATUS_MASTERED,
                'An iconic groove grind with both skates angled deeply on their H-blocks and inner/outer boot frames.',
                [
                    ['title' => 'Royale Boot Down Guide - StreetArchive', 'url' => 'https://www.youtube.com/watch?v=example10'],
                ],
                [
                    'Drop your ankles into the boot down position for stability.',
                    'Approach the rail at a slight angle.',
                ]
            ),
        ];
    }

    /**
     * @param string[] $difficulties
     * @param string[] $statuses
     * @return Trick[]
     */
    public function filter(
        string $search = '',
        string $discipline = 'all',
        array $difficulties = [],
        array $statuses = [],
        string $sort = 'recommended'
    ): array {
        $tricks = $this->findAll();

        $filtered = array_filter($tricks, static function (Trick $trick) use ($search, $discipline, $difficulties, $statuses): bool {
            if ($search !== '' && !str_contains(mb_strtolower($trick->getName()), mb_strtolower($search))) {
                return false;
            }

            if ($discipline !== '' && strtolower($discipline) !== 'all' && strtolower($trick->getDiscipline()) !== strtolower($discipline)) {
                return false;
            }

            if ($difficulties !== [] && !in_array(strtolower($trick->getDifficulty()), array_map('strtolower', $difficulties), true)) {
                return false;
            }

            if ($statuses !== [] && !in_array(strtolower($trick->getStatus()), array_map('strtolower', $statuses), true)) {
                return false;
            }

            return true;
        });

        $results = array_values($filtered);

        if ($sort === 'az') {
            usort($results, static fn(Trick $a, Trick $b): int => strcmp($a->getName(), $b->getName()));
        } elseif ($sort === 'za') {
            usort($results, static fn(Trick $a, Trick $b): int => strcmp($b->getName(), $a->getName()));
        }

        return $results;
    }

    public function findById(int $id): ?Trick
    {
        foreach ($this->findAll() as $trick) {
            if ($trick->getId() === $id) {
                return $trick;
            }
        }

        return null;
    }

    /** @return Trick[] */
    public function findRelated(int $excludeId, int $limit = 2): array
    {
        $others = array_values(array_filter(
            $this->findAll(),
            static fn(Trick $trick): bool => $trick->getId() !== $excludeId
        ));

        return array_slice($others, 0, $limit);
    }
}