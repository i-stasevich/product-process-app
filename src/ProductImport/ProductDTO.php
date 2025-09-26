<?php

declare(strict_types=1);

namespace App\ProductImport;

use Symfony\Component\Validator\Constraints as Assert;

class ProductDTO
{
    public function __construct(
        #[Assert\Sequentially([
            new Assert\NotBlank(),
            new Assert\Length(max: 10),
            new Assert\Regex('/^P\d{4}$/'),
        ])]
        public string $code,
        #[Assert\Sequentially([
            new Assert\NotBlank(),
            new Assert\Length(max: 50),
            new Assert\Regex('/^[a-zA-Z0-9\s\'"\.,_\-!\?]+$/'),
        ])]
        public string $name,
        #[Assert\Sequentially([
            new Assert\NotBlank(),
            new Assert\Length(max: 255),
            new Assert\Regex('/^[a-zA-Z0-9\s\'"\.,_\-!\?]+$/'),
        ])]
        public string $description,
        #[Assert\PositiveOrZero]
        public int $amount,
        #[Assert\Sequentially([
            new Assert\NotBlank(),
            new Assert\LessThanOrEqual(1000),
            new Assert\Expression(
                expression: 'this.validateCostAndAmount()',
                message: 'Low cost and stock number'
            )
        ])]
        public string $price,
        public bool $discontinued,
    ) {
    }

    public function validateCostAndAmount(): bool
    {
        return (float) $this->price >= 5.00 || $this->amount >= 10;
    }
}
