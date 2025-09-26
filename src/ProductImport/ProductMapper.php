<?php

declare(strict_types=1);

namespace App\ProductImport;

use Exception;

class ProductMapper
{
    public const COL_CODE = 0;
    public const COL_NAME = 1;
    public const COL_DESCRIPTION = 2;
    public const COL_AMOUNT = 3;
    public const COL_PRICE = 4;
    public const COL_DISCONTINUED = 5;

    public static function map(array $line)
    {
        if (count($line) !== 6) {
            throw new Exception('Invalid data');
        }

        $productCode = trim((string) $line[self::COL_CODE]);
        $productName = trim((string) $line[self::COL_NAME]);
        $productDescription = trim((string) $line[self::COL_DESCRIPTION]);

        if (preg_match('/^\d+$/', $line[self::COL_AMOUNT]) === 0) {
            throw new Exception('Invalid data for amount column');
        }

        $amount = (int) $line[self::COL_AMOUNT];
        $price = trim($line[self::COL_PRICE], "$ \n\r\t\v\0");

        if (!is_numeric($price)) {
            throw new Exception('Invalid data for price column');
        }

        $discontinued = $line[self::COL_DISCONTINUED] === 'yes';

        return new ProductDTO(
            $productCode,
            $productName,
            $productDescription,
            $amount,
            $price,
            $discontinued
        );
    }

    public static function isHeaderLine(array $line): bool
    {
        $productCode = trim((string) $line[self::COL_CODE]);

        return $productCode === 'Product Code';
    }
}
