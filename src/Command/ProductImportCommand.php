<?php

declare(strict_types=1);

namespace App\Command;

use App\ProductImport\ProductMapper;
use App\Repository\ProductRepository;
use Exception;
use League\Flysystem\FilesystemOperator;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsCommand(
    name: 'product:import',
    description: 'Process CSV file with products and add them to the database.',
)]
class ProductImportCommand extends Command
{
    public function __construct(
        private readonly FilesystemOperator $productFilesystem,
        private readonly ValidatorInterface $validator,
        private readonly ProductRepository $productRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('file', InputArgument::REQUIRED, 'Path to the file')
            ->addOption('test', null, InputOption::VALUE_NONE, 'Do not save data to the database')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $filePath = $input->getArgument('file');

        if (!$this->productFilesystem->fileExists($filePath)) {
            $io->error('File does not exist: ' . $filePath);

            return Command::FAILURE;
        }

        $testMode = (bool) $input->getOption('test');

        $success = 0;
        $skipped = 0;
        $failed = 0;
        $processedCodes = [];

        $stream = $this->productFilesystem->readStream($filePath);

        while (($line = fgetcsv($stream)) !== false) {
            if (ProductMapper::isHeaderLine($line)) {
                continue;
            }

            try {
                $productDTO = ProductMapper::map($line);

                $product = $this->productRepository->findByCode($productDTO->code);

                if ($product !== null || in_array($productDTO->code, $processedCodes, true)) {
                    $skipped++;
                    $io->note('Skipped product: ' . json_encode($line) . '. Already exists in the database');

                    continue;
                }

                $processedCodes[] = $productDTO->code;

                $errors = $this->validator->validate($productDTO);

                if (count($errors) > 0) {
                    $skipped++;
                    $io->note('Skipped product: ' . json_encode($line) . '. Errors: ' . $errors);

                    continue;
                }

                if (!$testMode) {
                    $this->productRepository->addProduct($productDTO);
                }

                $success++;
            } catch(Exception $e) {
                $failed++;
                $io->warning('Failed product: ' . json_encode($line) . '. Error: ' . $e->getMessage());
            }
        }

        if (!$testMode) {
            $this->productRepository->save();
        }

        fclose($stream);

        $io->success(sprintf(
            'Products imported. total: %d, success: %d, skipped: %d, failed: %d, ',
            $success + $skipped + $failed,
            $success,
            $skipped,
            $failed
        ));

        return Command::SUCCESS;
    }
}
