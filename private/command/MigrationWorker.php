<?php

namespace command;


use classes\Command;
use classes\Config;
use classes\DB;

include_once __DIR__ . '/../../autoload.php';


class MigrationWorker extends Command
{
    const EXEC_TIME = 20 * 60;                                // Время исполнения скрипта по умолчанию
    const COMMAND_KEY_PREFIX = parent::COMMAND_KEY_PREFIX . __CLASS__; // Ключ для отслеживания запущенного скрипта

    const MODELS_LIST = [
        'ArticleModel'
    ];

    // todo Сделать логику по удалению таблиц, если $down === true
    public static function run(bool $down = false): string
    {
        $res = [];
        $db = Config::$config['DB_NAME'];

        foreach (self::MODELS_LIST as $modelClass) {
            /** @var \BaseModel $modelClass */
            try {
                $modelClass::find()->one();
            } catch (\Throwable $e) {
                $res[] = $e->getMessage();

                $tableName = $modelClass::TABLE_NAME;
                $res[] = "$tableName creation result: "
                    . DB::queryInsert(
                        "CREATE TABLE `$db`.`$tableName` ("
                        . implode(
                            ', ',
                            array_map(fn($fieldName, $fieldType) => "`$fieldName` $fieldType",
                                array_keys($modelClass::DB_SETTINGS['field_types']),
                                $modelClass::DB_SETTINGS['field_types'])
                        )
                        . ', '
                        . implode(
                            ', ',
                            array_map(fn($indexConfig) => "$indexConfig",
                                $modelClass::DB_SETTINGS['indices'])
                        )
                        . ') '
                        . $modelClass::DB_SETTINGS['options']
                    );
            }

            if (self::timeToEndOfExecution() < self::DEFAULT_TIME_TO_LIVE) {
                break;
            }
        }

        return implode("\n", $res);
    }
}

return MigrationWorker::run();//(new MigrationWorker(__FILE__))->run();