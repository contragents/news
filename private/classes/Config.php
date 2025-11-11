<?php

namespace classes;

class Config
{
    const DEV = 'dev';
    const PROD = 'prod';
    const COMMENT_CHAR = '#';
    const EQUAL_CHAR = '=';

    public static array $config = [];
    public static array $envConfig = [];

    // Соответствие $config-параметров и .env-параметров для замены
    const REPLACE_PARAMS = [
        'env' => ['key' => 'YII_ENV'],
        'cache' => [
            'HOST' => ['key' => 'KEYDB_HOST'],
            'PORT' => ['key' => 'KEYDB_PORT']
        ],
        'db' => [
            'SQL_HOST' => ['key' => 'DB_HOST'],
            'SQL_USER' => ['key' => 'DB_USER'],
            'SQL_PASSWORD' => ['key' => 'DB_PASSWORD'],
            'SQL_DB_NAME' => ['key' => 'DB_DATABASE'],
        ],
    ];

    /**
     * Parsing .env file to ::$envConfig array
     * @return void
     */
    public static function parseEnv()
    {
        $envArr = file(__DIR__ . '/../../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($envArr as $string) {
            $string = trim($string);

            if (!str_starts_with($string, self::COMMENT_CHAR)) {
                $paramValue = explode(self::EQUAL_CHAR, $string);

                if (is_array($paramValue) && count($paramValue) == 2) {
                    self::$envConfig[$paramValue[0]] = $paramValue[1];
                } elseif (is_array($paramValue) && count($paramValue) > 2) {
                    // Several '=' found
                    $keyValue = $paramValue[0];
                    unset($paramValue[0]);
                    self::$envConfig[$keyValue] = implode(self::EQUAL_CHAR, $paramValue);
                }
            }
        }
    }

    /**
     * Adds ::$envConfig to ::$config
     * @return void
     */
    public static function makeEnvironment(): void
    {
        self::$config += self::$envConfig;
    }

    public static function isDev()
    {
        return self::$config['YII_ENV'] === self::DEV;
    }

    public static function noRedis(): bool
    {
        return (self::$config['REDIS'] ?? false) === 'no';
    }
}