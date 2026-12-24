<?php

declare(strict_types=1);

namespace Database;

use Helpers\Settings;
use mysqli;

/**
 * 環境設定を利用してMySQLへの接続を管理するクラス。
 * コンストラクタの引数によって接続情報を個別に上書きできる。
 */
class MySQLWrapper extends mysqli
{
    public function __construct(
        ?string $hostname = 'localhost',
        ?string $username = null,
        ?string $password = null,
        ?string $database = null,
        ?int $port = null,
        ?string $socket = null
    ) {
        $username ??= Settings::env('DATABASE_USER');
        $password ??= Settings::env('DATABASE_USER_PASSWORD');
        $database ??= Settings::env('DATABASE_NAME');

        parent::__construct(
            $hostname,
            $username,
            $password,
            $database,
            $port,
            $socket
        );
    }

    // 現在接続しているデータベースの名前を取得
    public function getDatabaseName(): string
    {
        $result = $this->query("SELECT database() AS the_db");
        $row = $result->fetch_row();    // 取得結果から1行を数値インデックスの配列として取得

        return $row[0];
    }
}