<?php
declare(strict_types=1);

namespace App\Entity;

final class Spot
{
    private int $id;
    private string $name;
    private string $location;
    private float $rating;
    private int $reviewsCount;
    private string $disciplines;
    private bool $isOpen;
    private string $description;

    public function __construct(
        int $id,
        string $name,
        string $location,
        float $rating,
        int $reviewsCount,
        string $disciplines,
        bool $isOpen = true,
        string $description = ''
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->location = $location;
        $this->rating = $rating;
        $this->reviewsCount = $reviewsCount;
        $this->disciplines = $disciplines;
        $this->isOpen = $isOpen;
        $this->description = $description;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    public function getReviewsCount(): int
    {
        return $this->reviewsCount;
    }

    public function getDisciplines(): string
    {
        return $this->disciplines;
    }

    public function isOpen(): bool
    {
        return $this->isOpen;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}