<?php

declare(strict_types=1);

namespace Commands\Programs;

use Commands\AbstractCommand;
use Commands\Argument;
use Exception;

class CodeGeneration extends AbstractCommand
{
    protected static ?string $alias = 'code-gen';
    protected static bool $requiredCommandValue = true;

    public static function getArguments(): array
    {
        return [
            new Argument('name')
                ->description('Name of the resource to generate.')
                ->required(true),
        ];
    }

    public function execute(): int
    {
        $codeGenType = $this->getCommandValue();
        $argumentValue = $this->getArgumentValue('name');
        $this->log('Generating code for.......' . $codeGenType);

        if ($codeGenType === 'migration') {
            $this->generateMigrationFile($argumentValue);
        } elseif ($codeGenType === 'command') {
            $this->generateCommandFile($argumentValue);
        } else {
            throw new Exception("Unknown code generation type: {$codeGenType}");
        }

        return 0;
    }

    private function generateCommandFile(string $name): void
    {
        $className = $this->toPascalCase($name);
        $template = $this->generateTemplate($className, $name);

        $this->createCommandFile($className, $template);
        $this->registerCommand($className);

        $this->log("Command {$className} generated successfully.");
    }

    private function generateTemplate(string $className, string $alias): string
    {
        $template = <<<'PHP'
        <?php

        declare(strict_types=1);

        namespace Commands\Programs;

        use Commands\AbstractCommand;
        use Commands\Argument;

        class %s extends AbstractCommand
        {
            protected static ?string $alias = '%s';

            // TODO: 引数を設定してください。
            public static function getArguments(): array
            {
                return [];
            }

            // TODO: 実行コードを記述してください。
            public function execute(): int
            {
                return 0;
            }
        }
        PHP;

        $code = sprintf($template, $className, $alias);
        return $code;
    }

    private function createCommandFile(string $className, string $template): void
    {
        $filepath = __DIR__ . '/' . $className . '.php';

        if (file_exists($filepath)) {
            throw new Exception('Command already exists.');
        }

        if (file_put_contents($filepath, $template) === false) {
            throw new Exception('Failed to create command file.');
        }
    }

    private function registerCommand(string $className): void
    {
        $registryPath = dirname(__DIR__) . '/registry.php';
        $commands = file_get_contents($registryPath);

        if ($commands === false) {
            throw new Exception('Failed to read registry.php.');
        }

        $newCommand = "    Commands\\Programs\\{$className}::class," . PHP_EOL;

        $commands = str_replace('];', $newCommand . '];', $commands);

        if (file_put_contents($registryPath, $commands) === false) {
            throw new Exception('Failed to update registry.php.');
        }
    }

    private function generateMigrationFile(string $migrationName): void
    {
        $filename = sprintf('%s-%s-%s.php', date('Y-m-d'), time(), $migrationName);

        $migrationContent = $this->getMigrationContent($migrationName);

        $path = dirname(__DIR__, 2) . '/Database/Migrations/' . $filename;

        if (file_put_contents($path, $migrationContent) === false) {
            throw new Exception(
                "Failed to create migration file: {$filename}"
            );
        }

        $this->log("Migration {$filename} generated successfully.");
    }

    private function getMigrationContent(string $migrationName): string
    {
        $className = $this->toPascalCase($migrationName);

        return <<<MIGRATION
        <?php
        namespace Database\Migrations;

        use Database\SchemaMigration;

        class {$className} implements SchemaMigration
        {
            public function up(): array
            {
                // マイグレーションロジックをここに追加してください
                return [];
            }

            public function down(): array
            {
                // ロールバックロジックを追加してください
                return [];
            }
        }
        MIGRATION;
    }

    private function toPascalCase(string $name): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $name)));
    }
}