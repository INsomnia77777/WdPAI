<?php
declare(strict_types=1);

namespace App\Entity;

final class Group
{
    private int $id;
    private string $initials;
    private string $name;
    private int $studentsCount;
    private int $onlineCount;
    private string $badge;
    private string $pinnedNote;
    /** @var array{month: string, day: string, title: string, timeLocation: string, rsvp: string} */
    private array $nextSession;
    /** @var array<int, array{initials: string, author: string, role: string, time: string, text: string}> */
    private array $messages;

    public function __construct(
        int $id,
        string $initials,
        string $name,
        int $studentsCount,
        int $onlineCount,
        string $badge,
        string $pinnedNote,
        array $nextSession,
        array $messages = []
    ) {
        $this->id = $id;
        $this->initials = $initials;
        $this->name = $name;
        $this->studentsCount = $studentsCount;
        $this->onlineCount = $onlineCount;
        $this->badge = $badge;
        $this->pinnedNote = $pinnedNote;
        $this->nextSession = $nextSession;
        $this->messages = $messages;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getInitials(): string
    {
        return $this->initials;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getStudentsCount(): int
    {
        return $this->studentsCount;
    }

    public function getOnlineCount(): int
    {
        return $this->onlineCount;
    }

    public function getBadge(): string
    {
        return $this->badge;
    }

    public function getPinnedNote(): string
    {
        return $this->pinnedNote;
    }

    public function getNextSession(): array
    {
        return $this->nextSession;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }
}