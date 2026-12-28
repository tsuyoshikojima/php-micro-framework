<?php 

declare(strict_types=1);

namespace Commands\Programs;

use Commands\AbstractCommand;
use Commands\Argument;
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
        ];
    }

    #[Override]
    public function execute(): int
    {
        $rollback = $this->getArgumentValue('rollback');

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
                        'option' => [
                            'min_range' => 1
                        ]
                    ]
                );

            if ($rollback === false) {
                fwrite(STDERR, "Rollback count must be a positive integer.\n");
                return 1;
            }

            $this->log('Running rollback ....');

            for ($i = 0; $i < $rollback; $i++) {
                $this->rollback();
            }
        }

        return 0;
    } 

    private function migrate(): void
    {
        $this->log("Running migrations...");
        $this->log("Migration ended...\n");
    }

    private function rollback(): void 
    {
        $this->log("Rolling back migration...\n");
    }
}