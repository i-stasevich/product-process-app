<?php

declare(strict_types=1);

namespace App\Entity;

use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Table(name: 'products')]
#[ORM\Entity]
class Product
{
    #[ORM\Column(name: 'id', type: Types::INTEGER, nullable: false, options: ['unsigned' => true])]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private int $id;

    #[ORM\Column(name: 'code', type: Types::STRING, length: 10, unique: true, nullable: false)]
    private string $code;

    #[ORM\Column(name: 'name', type: Types::STRING, length: 50, nullable: false)]
    private string $name;

    #[ORM\Column(name: 'description', type: Types::STRING, length: 255, nullable: false)]
    private string $description;

    #[ORM\Column(name: 'amount', type: Types::SMALLINT, nullable: false, options: ['unsigned' => true])]
    private int $amount;

    #[ORM\Column(name: 'price', type: Types::DECIMAL, precision: 8, scale: 2, nullable: false)]
    private string $price;

    #[ORM\Column(name: 'is_discontinued', type: Types::BOOLEAN, nullable: false, options: ['default' => 0])]
    private bool $discontinued;

    #[ORM\Column(name: 'discontinued_date', type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?DateTimeImmutable $discontinuedDate = null;

    #[Gedmo\Timestampable(on: 'create')]
    #[ORM\Column(name: 'created_at', type: Types::DATETIME_IMMUTABLE, columnDefinition: 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP')]
    private DateTimeImmutable $createdAt;

    #[Gedmo\Timestampable(on: 'update')]
    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_IMMUTABLE, columnDefinition: 'DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP')]
    private DateTimeImmutable $updatedAt;

    public function __construct(
        string $code,
        string $name,
        string $description,
        int $amount,
        string $price,
        bool $discontinued
    ) {
        $this->code = $code;
        $this->name = $name;
        $this->description = $description;
        $this->amount = $amount;
        $this->price = $price;
        $this->discontinued = $discontinued;

        if ($discontinued) {
            $this->discontinuedDate = new DateTimeImmutable();
        }

        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function isDiscontinued(): bool
    {
        return $this->discontinued;
    }

    public function getDiscontinuedDate(): ?DateTimeImmutable
    {
        return $this->discontinuedDate;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
