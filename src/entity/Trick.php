<?php
declare(strict_types=1);

namespace App\Entity;

final class Trick
{
    public const STATUS_UNLEARNED = 'Unlearned';
    public const STATUS_LEARNING = 'Learning';
    public const STATUS_MASTERED = 'Mastered';

    private int $id;
    private string $name;
    private string $discipline;
    private string $difficulty;
    private string $status;
    private string $description;
    /** @var array<int, array{title: string, url: string}> */
    private array $tutorials;
    /** @var string[] */
    private array $tips;

    public function __construct(
        int $id,
        string $name,
        string $discipline,
        string $difficulty,
        string $status,
        string $description = '',
        array $tutorials = [],
        array $tips = []
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->discipline = $discipline;
        $this->difficulty = $difficulty;
        $this->status = $status;
        $this->description = $description;
        $this->tutorials = $tutorials;
        $this->tips = $tips;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDiscipline(): string
    {
        return $this->discipline;
    }

    public function getDifficulty(): string
    {
        return $this->difficulty;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getTutorials(): array
    {
        return $this->tutorials;
    }

    public function getTips(): array
    {
        return $this->tips;
    }

    public function getStatusCssClass(): string
    {
        return match (strtolower($this->status)) {
            'mastered' => 'status-mastered',
            'learning' => 'status-learning',
            default => 'status-unlearned',
        };
    }
}