<?php
declare(strict_types=1);

namespace App\Repository;

use App\Entity\Group;

final class GroupRepository
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['group_messages'])) {
            $_SESSION['group_messages'] = [];
        }
    }

    /** @return Group[] */
    public function findAll(): array
    {
        $baseGroups = [
            1 => [
                'initials' => 'SF',
                'name' => 'Slalom foundations',
                'studentsCount' => 12,
                'onlineCount' => 8,
                'badge' => '4 new',
                'pinnedNote' => 'Pinned: Bring your cones & protective gear to every session.',
                'nextSession' => [
                    'month' => 'NOV',
                    'day' => '03',
                    'title' => 'Find your flow: cross & Nelson',
                    'timeLocation' => '18:00–19:30 · Place de la Bastille',
                    'rsvp' => '9 going · 2 maybe · 1 awaiting reply',
                ],
                'messages' => [
                    [
                        'initials' => 'AK',
                        'author' => 'Alex Kim',
                        'role' => 'INSTRUCTOR',
                        'time' => '10:24',
                        'text' => "Crew! Tonight we're linking the cross into a Nelson. Come warmed up — we'll start with a few balance drills.",
                    ],
                    [
                        'initials' => 'MC',
                        'author' => 'Maya Chen',
                        'role' => '',
                        'time' => '10:31',
                        'text' => "Can't wait! Just uploaded my cross video for review. Finally got a clean run through all 10 cones.",
                    ],
                    [
                        'initials' => 'LM',
                        'author' => 'Leo Martin',
                        'role' => '',
                        'time' => '10:34',
                        'text' => "Nice one Maya! I'll bring the extra cones tonight.",
                    ],
                ],
            ],
            2 => [
                'initials' => 'FF',
                'name' => 'Friday freeride',
                'studentsCount' => 10,
                'onlineCount' => 5,
                'badge' => '2 new',
                'pinnedNote' => 'Pinned: Reflective lights required for evening city routes.',
                'nextSession' => [
                    'month' => 'NOV',
                    'day' => '04',
                    'title' => 'City flow session',
                    'timeLocation' => '18:30–20:00 · Quai de la Gare',
                    'rsvp' => '7 going · 3 maybe',
                ],
                'messages' => [
                    [
                        'initials' => 'AK',
                        'author' => 'Alex Kim',
                        'role' => 'INSTRUCTOR',
                        'time' => '09:15',
                        'text' => 'We will practice powerslides and quick curb drops along the river.',
                    ],
                ],
            ],
            3 => [
                'initials' => 'PP',
                'name' => 'Park progression',
                'studentsCount' => 6,
                'onlineCount' => 3,
                'badge' => '',
                'pinnedNote' => 'Pinned: Helmet and wrist guards are mandatory in the bowl.',
                'nextSession' => [
                    'month' => 'NOV',
                    'day' => '07',
                    'title' => 'First grinds',
                    'timeLocation' => '10:00–12:00 · Bercy Skatepark',
                    'rsvp' => '5 going · 1 awaiting reply',
                ],
                'messages' => [
                    [
                        'initials' => 'SR',
                        'author' => 'Sofia Rivera',
                        'role' => '',
                        'time' => '14:10',
                        'text' => 'Bringing wax for the low practice ledge!',
                    ],
                ],
            ],
        ];

        $result = [];
        foreach ($baseGroups as $id => $data) {
            $sessionMessages = $_SESSION['group_messages'][$id] ?? [];
            $allMessages = array_merge($data['messages'], $sessionMessages);

            $result[] = new Group(
                $id,
                $data['initials'],
                $data['name'],
                $data['studentsCount'],
                $data['onlineCount'],
                $data['badge'],
                $data['pinnedNote'],
                $data['nextSession'],
                $allMessages
            );
        }

        return $result;
    }

    public function findById(int $id): ?Group
    {
        foreach ($this->findAll() as $group) {
            if ($group->getId() === $id) {
                return $group;
            }
        }

        return null;
    }

    public function addMessage(int $groupId, string $text): void
    {
        $_SESSION['group_messages'][$groupId][] = [
            'initials' => 'AK',
            'author' => 'Alex Kim',
            'role' => 'INSTRUCTOR',
            'time' => date('H:i'),
            'text' => $text,
        ];
    }
}