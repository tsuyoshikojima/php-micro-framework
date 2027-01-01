<?php

declare(strict_types=1);

namespace Commands\Programs;

use Commands\AbstractCommand;
use Database\MySQLWrapper;
use Database\Seeder;
use RuntimeException;

class Seed extends AbstractCommand
{
    protected static ?string $alias = 'seed';

    public static function getArguments(): array
    {
        return [];
    }

    public function execute(): int
    {
        $this->runAllSeeds();

        return 0;
    }

    private function runAllSeeds(): void
    {
        $directoryPath = dirname(__DIR__, 2) . '/Database/Seeds';
        
        $files = glob($directoryPath . '/*.php');

        if ($files === false) {
            throw new RuntimeException('Failed to retrieve seed files.');
        }

        $mysqli = new MySQLWrapper();

        try {
            foreach ($files as $file) {
                $className = 'Database\\Seeds\\'
                    . pathinfo($file, PATHINFO_FILENAME);

                if (
                    !class_exists($className)
                    || !is_subclass_of($className, Seeder::class)
                ) {
                    throw new RuntimeException(
                        "Invalid seeder class: {$className}"
                    );
                }

                $this->log("Running seeder: {$className}");

                $seeder = new $className($mysqli);
                $seeder->seed();
            }
        } finally {
            $mysqli->close();
        }

        $this->log('Seeding completed.');
    }
}


