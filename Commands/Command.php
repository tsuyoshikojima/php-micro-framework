<?php

declare(strict_types=1);

namespace Commands;

/**
 * 各コマンドが実装すべきメソッドを定義
 */
interface Command
{
    // コマンドの仕様に関するものでインスタンスに依存しないものは静的メソッドとする

    // コマンド名を取得
    public static function getAlias(): string;

    // 使用可能なオプションの定義を取得
    /** @return Argument[] */
    public static function getArguments(): array;

    // ヘルプメッセージを取得
    public static function getHelp(): string;

    // コマンド本体の値が必須か判定
    public static function isCommandValueRequired(): bool;

    // 実際に渡されたオプションの値を取得
    public function getArgumentValue(string $arg): string | bool;

    // コマンドの処理を実行
    public function execute(): int;
}