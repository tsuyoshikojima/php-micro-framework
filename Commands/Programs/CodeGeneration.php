<?php

declare(strict_types=1);

namespace Commands\Programs;

use Commands\AbstractCommand;
use Commands\Argument;
use Exception;

class CodeGeneration extends AbstractCommand
{
    protected static ?string $alias = 'code-gen';
    protected static bool $requiredCommandValue = false;

    public static function getArguments(): array
    {
        return [
            new Argument('generate-command')
                ->description('Generate and register a new command using a kebab-case name (e.g. db-wipe).')
                ->required(false),
        ];
    }

    public function execute(): int
    {
        $newCommand = $this->getArgumentValue('generate-command');

        if (!is_string($newCommand) ||
            preg_match('/^[a-z]+(?:-[a-z]+)*$/D', $newCommand) !== 1) {
            throw new Exception('Invalid command name.');
        }

        $className = $this->toPascalCase($newCommand);
        $template = $this->generateTemplate($className, $newCommand);

        $this->createCommandFile($className, $template);
        $this->registerCommand($className);

        $this->log("Command {$className} generated successfully.");

        return 0;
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

    private function toPascalCase(string $name): string
    {
        return str_replace('-', '', ucwords($name, '-'));
    }
}