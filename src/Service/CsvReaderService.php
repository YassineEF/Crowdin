<?php

namespace App\Service;

use League\Csv\Reader;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Source;
use App\Entity\Project;
use Doctrine\DBAL\Connection;

class CsvReaderService
{
    private EntityManagerInterface $entityManager;
    private Connection $connection;

    public function __construct(EntityManagerInterface $entityManager, Connection $connection)
    {
        $this->entityManager = $entityManager;
        $this->connection = $connection;
    }

    function readCsvFile(string $filePath): array
    {
        $csv = Reader::createFromPath($filePath, 'r');
        $csv->setDelimiter(';');
        $csv->setHeaderOffset(0);
    
        $header = $csv->getHeader();
        $dataArray = [];
    
        foreach ($csv as $record) {
            $dataArray = array_combine($header, $record);
        }
        return $dataArray;
    }

    public function saveCsvDataToSourceTable(array $csvData, Project $project): void
    {
        foreach ($csvData as $key => $contentArray) {
            $source = new Source();
            $source->setTitle($key);
            $source->setContent($contentArray);
            $source->setProject($project);

            $source->saveEntity($this->entityManager);
        }
    }
}

