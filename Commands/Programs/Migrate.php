<?php 

declare(strict_types=1);

namespace Commands\Programs;

use Commands\AbstractCommand;
use Commands\Argument;
use Database\MySQLWrapper;
use Exception;
use Override;

class Migrate extends AbstractCommand
{
    protected static ?string $alias = 'migrate';

    #[Override]
    public static function getArguments(): array
    {
        return [
            new Argument('rollback')
                ->description('Roll backwards. An integer n may also be provided to rollback n times.')
                ->required(false)
                ->allowAsShort(true),
            new Argument('init')
                ->description("Create the migrations table if it doesn't exist.")
                ->required(false)
                ->allowAsShort(true),
        ];
    }

    #[Override]
    public function execute(): int
    {
        $rollback = $this->getArgumentValue('rollback');

        if ($this->getArgumentValue('init')) {
            $this->createMigrationsTable();
        }

        if ($rollback === false) {
            $this->log('Starting migration ....');
            $this->migrate();
        } else {
            $rollback = $rollback === true 
                ? 1
                : filter_var(
                    $rollback,
                    FILTER_VALIDATE_INT,
                    [
                        'options' => [
                            'min_range' => 1
                        ]
                    ]
                );

            if ($rollback === false) {
                fwrite(STDERR, "Rollback count must be a positive integer.\n");
                return 1;
            }

            $this->log('Running rollback ....');

            $this->rollback($rollback);
        }

        return 0;
    } 

    private function createMigrationsTable(): void
    {
        $this->log("Creating migrations table if necessary...");

        $mysqli = new MySQLWrapper();

        $mysqli->query('
            CREATE TABLE IF NOT EXISTS migrations (
                id INT PRIMARY KEY AUTO_INCREMENT,
                filename VARCHAR(255) NOT NULL
            );
        ');

        $this->log("Done setting up migration tables.");
    }

    private function migrate(): void
    {
        $this->log("Running migrations...");

        $lastMigration = $this->getLastMigration();
        $allMigrations = $this->getAllMigrationFiles();

        $startIndex = $lastMigration ? array_search($lastMigration, $allMigrations) + 1 : 0;

        for ($i = $startIndex; $i < count($allMigrations); $i++) {
            $filename = $allMigrations[$i];
            require_once $filename;

            $migrationClass = $this->getClassnameFromMigrationFilename($filename);
            $migration = new $migrationClass();

            $this->log(sprintf("Processing up migration for %s", $migrationClass));

            $queries = $migration->up();

            if (empty($queries)) {
                throw new Exception("Must have queries to run for . " . $migrationClass);
            }

            $this->processQueries($queries);
            $this->insertMigration($filename);
        }

        $this->log("Migration ended...\n");
    }

    private function getClassnameFromMigrationFilename(string $filename): string
    {
        if (preg_match('/([^_]+)\.php$/', $filename, $matches)) {
            return sprintf("%s\%s", 'Database\Migrations', $matches[1]);
        } else {
            throw new Exception("Unexpected migration filename format: " . $filename);
        }
    }

    private function getLastMigration(): ?string
    {
        $mysqli = new MySQLWrapper();

        $query = 'SELECT filename FROM migrations ORDER BY id DESC LIMIT 1';
        $result = $mysqli->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['filename'];
        }

        return null;
    }

    // Migrationディレクトリ下のファイル一覧を昇順または降順で取得
    private function getAllMigrationFiles(string $order='asc'): array
    {
        $directory = dirname(__DIR__, 2) . '/Database/Migrations';

        // Migrationsディレクトリ内のphp拡張子ファイルを文字列の配列として取得
        $allFiles = glob($directory . '/*.php');

        usort($allFiles, function ($a, $b) use ($order) {
            $compareResult = strcmp($a, $b);
            return $order === 'asc' ? $compareResult : -$compareResult;
        });

        return $allFiles;
    }

    private function processQueries(array $queries): void
    {
        $mysqli = new MySQLWrapper();

        foreach ($queries as $query) {
            $mysqli->query($query);
            $this->log('Ran query: ' . $query);
        }
    }

    private function insertMigration(string $filename): void
    {
        $mysqli = new MySQLWrapper();

        $statement = $mysqli->prepare('INSERT INTO migrations (filename) VALUES (?)');
        $statement->bind_param('s', $filename);
        $statement->execute();
        $statement->close();
    }

    private function rollback(int $n = 1): void 
    {
        $this->log("Rolling back {$n} migration(s)...\n");

        $lastMigration = $this->getLastMigration();

        if ($lastMigration === null) {
            $this->log('No migrations to rollback.');
            return;
        }

        $allMigrations = $this->getAllMigrationFiles();

        $lastMigrationIndex = array_search($lastMigration, $allMigrations);

        // DBに適用履歴があるのにファイルが存在しない場合
        if ($lastMigrationIndex === false) {
            throw new Exception("Migration file not found: {$lastMigration}");
        }

        $count = 0;

        for ($i = $lastMigrationIndex; $count < $n && $i >= 0; $i--) {
            $filename = $allMigrations[$i];

            require_once $filename;

            $this->log("Rolling back: {$filename}");

            $migrationClass = $this->getClassnameFromMigrationFilename($filename);
            $migration = new $migrationClass();

            $queries = $migration->down();

            if (empty($queries)) {
                throw new Exception("No rollback queries defined for {$migrationClass}.");
            }

            $this->processQueries($queries);
            $this->removeMigration($filename);

            $count++;
        }

        $this->log("Rollback completed.\n");
    }

    private function removeMigration(string $filename): void
    {
        $mysqli = new MySQLWrapper();

        $statement = $mysqli->prepare('
            DELETE FROM migrations WHERE filename = ?
        ');

        $statement->bind_param('s', $filename);
        $statement->execute();
        $statement->close();
    }
}