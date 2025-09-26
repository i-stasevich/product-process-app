<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Product;
use App\ProductImport\ProductDTO;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

readonly class ProductRepository
{
    /**
     * @var EntityRepository<Product>
     */
    private EntityRepository $repository;

    public function __construct(private EntityManagerInterface $em)
    {
        $this->repository = $em->getRepository(Product::class);
    }

    public function findByCode(string $code): ?Product
    {
        return $this->repository->findOneBy(['code' => $code]);
    }

    public function addProduct(ProductDTO $productDTO): void
    {
        $product = new Product(
            $productDTO->code,
            $productDTO->name,
            $productDTO->description,
            $productDTO->amount,
            $productDTO->price,
            $productDTO->discontinued,
        );

        $this->em->persist($product);
    }

    public function save(): void
    {
        $this->em->flush();
    }
}
