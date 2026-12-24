<?php

namespace Helpers;

use ReadAndParseEnvException;

/**
 * .envファイルから環境設定を取得するクラス
 */

class Settings
{
    private const ENV_PATH = '.env';

    public static function env(string $pair): string
    {
        $config = parse_ini_file(dirname(__DIR__) . '/' . self::ENV_PATH);

        if ($config === false) {
            throw new ReadAndParseEnvException();
        }

        return $config[$pair];
    } 
}