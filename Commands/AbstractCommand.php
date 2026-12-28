<?php

declare(strict_types=1);

namespace Commands;

use Exception;
use Override;

abstract class AbstractCommand implements Command
{
    protected ?string $value;
    protected array $argsMap = [];
    protected static ?string $alias = null;     // コマンドの別名
    protected static bool $requiredCommandValue = false;

    public function __construct()
    {
        $this->setUpArgsMap();
    }

    public function setUpArgsMap(): void
    {
        // コマンドライン引数をインデックスとコマンドの連想配列として取得
        $args = $GLOBALS['argv'];
        // エイリアスのインデックスを取得
        $startIndex = array_search(static::getAlias(), $args);

        if ($startIndex === false) {
            throw new Exception(sprintf("Could not find alias %s", static::getAlias()));
        } else {
            $startIndex++;
        }

        // コマンドの値が存在するかチェック
        if (!isset($args[$startIndex]) || str_starts_with($args[$startIndex], '-')) {
            if (static::isCommandValueRequired()) {
                throw new Exception(sprintf("%s's value is required.", static::getAlias()));
            }
        } else {
            $this->argsMap[static::getAlias()] = $args[$startIndex];     // コマンドとその値を配列に保存
            $startIndex++;
        }

        $shellArgs = [];    // オプションとその値の連想配列

        // CLIから受け取ったオプションとその値を配列に保存
        for ($i = $startIndex; $i < count($args); $i++) {
            $arg = $args[$i];

            // オプションかチェック
            if (str_starts_with($arg, '--')) {
                $key = substr($arg, 2);
            } elseif (str_starts_with($arg, '-')) {
                $key = substr($arg, 1);
            } else {
                throw new Exception('Option must start with -- or - .');
            }

            $shellArgs[$key] = true;

            // オプションが値を持つ場合はその値を保存
            if (isset($args[$i + 1]) && !str_starts_with($args[$i + 1], '-')) {
                $shellArgs[$key] = $args[$i + 1];
                $i++;
            }
        }

        // CLIから受け取ったオプションとその値を正式なオプション名に統一してプロパティに保存
        // また、定義された必須でないオプションが使用されていない場合はfalseとしてプロパティに保存
        foreach (static::getArguments() as $argument) {   // コマンドに定義されたオプションをループ
            $argString = $argument->getArgument();  // 正式なオプション名を取得
            $value = null;      // オプションの値を保存する変数を定義

            if ($argument->isShortAllowed() && isset($shellArgs[$argString[0]])) {
                $value = $shellArgs[$argString[0]];
            } elseif (isset($shellArgs[$argString])) {
                $value = $shellArgs[$argString];
            }

            if ($value === null) {
                if ($argument->isRequired()) {
                    throw new Exception(sprintf('Could not find the required argument %s', $argString));
                } else {
                    $this->argsMap[$argString] = false;
                }
            } else {
                $this->argsMap[$argString] = $value;
            }
        }

        $this->log(json_encode($this->argsMap));
    }

    #[Override]
    public static function getHelp(): string
    {
        $helpString = "Command: " . static::getAlias() . (static::isCommandValueRequired() ? " {value}" : "") . PHP_EOL;

        $arguments = static::getArguments();

        if (empty($arguments)) {
            return $helpString;
        }

        $helpString .= 'Arguments: ' . PHP_EOL;

        foreach ($arguments as $argument) {
            $helpString .= '  --' . $argument->getArgument();

            if ($argument->isShortAllowed()) {
                $helpString .= '(-' . $argument->getArgument()[0] . ')';
            }

            $helpString .= ': ' . $argument->getDescription();
            $helpString .= $argument->isRequired() ? '(Required)' : '(Optional)';
            $helpString .= PHP_EOL;
        }

        return $helpString;
    }

    #[Override]
    public static function getAlias(): string
    {
        // 継承先のコマンドの別名またはクラス名を返す
        return static::$alias ?? static::class;
    }

    #[Override]
    public static function isCommandValueRequired(): bool
    {
        return static::$requiredCommandValue;
    }

    public function getCommandValue(): string
    {
        return $this->argsMap[static::getAlias()] ?? "";
    }

    #[Override]
    public function getArgumentValue(string $arg): string|bool
    {
        // オプションの値が入力されているかどうか
        return $this->argsMap[$arg];
    }

    // CLIにメッセージを出力
    protected function log(string $info): void
    {
        fwrite(STDOUT, $info . PHP_EOL);
    }

    /** @return Argument[] */
    abstract public static function getArguments(): array;

    abstract public function execute(): int;
}