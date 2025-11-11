<?php

namespace classes;

/** Класс DB для работы с MariaDB */
class DB
{
    private static $_instance = null;

    public static ?\mysqli $DBConnect = null;

    private function __construct()
    {
        self::connect();
    }

    public static function transactionRollback()
    {
        if (self::$DBConnect === null) {
            return false;
        } else {
            return mysqli_rollback(self::$DBConnect);
        }
    }

    public static function transactionCommit()
    {
        if (self::$DBConnect === null) {
            return false;
        } else {
            return mysqli_commit(self::$DBConnect);
        }
    }

    public static function transactionStart(): bool
    {
        if (self::$DBConnect === null) {
            self::connect();
        }

        if (!mysqli_begin_transaction(self::$DBConnect)) {
            self::connect();
            return mysqli_begin_transaction(self::$DBConnect);
        }

        return true;
    }

    /**
     * @throws \Exception
     */
    private static function connect(): void
    {
        $connection = mysqli_init();
        $connection->options(MYSQLI_OPT_CONNECT_TIMEOUT, 100);
        $connection->options(MYSQLI_OPT_READ_TIMEOUT, 100);

        $res = $connection->real_connect(
            Config::$config['DB_HOST'],
            Config::$config['DB_USER'],
            Config::$config['DB_PASSWORD'],
            Config::$config['DB_NAME']
        );

        if ($res) {
            mysqli_set_charset($connection, "utf8mb4");
            self::$DBConnect = $connection;
        } else {
            throw new \Exception('Database connection error!!');
        }
    }

    public static function escapeString($str)
    {
        if (self::$DBConnect === null) {
            self::connect();
        }

        return mysqli_real_escape_string(self::$DBConnect, $str);
    }

    /**
     * @param $mysqlQuery string raw query
     * @return false|int records affected or false
     */
    public static function queryInsert($mysqlQuery)
    {
        if (self::$DBConnect === null) {
            self::connect();
        }

        $res = mysqli_query(self::$DBConnect, $mysqlQuery);

        $affectedRows = mysqli_affected_rows(self::$DBConnect);

        return $affectedRows > 0 ? $affectedRows : false;
    }

    public static function insertID()
    {
        return mysqli_insert_id(self::$DBConnect);
    }

    /**
     * @param $mysqlQuery
     * @return false|array
     * @throws \Exception
     */
    public static function queryArray($mysqlQuery): false|array
    {
        if (self::$DBConnect === null) {
            self::connect();
        }

        if ($res = mysqli_query(self::$DBConnect, $mysqlQuery)) {
            $rows = [];
            while ($row = mysqli_fetch_assoc($res)) {
                $rows[] = $row;
            }

            return $rows;
        } else {
            return false;
        }
    }

    /**
     * @param $mysqlQuery string
     * @return false|string result
     */
    public static function queryValue($mysqlQuery): false|string
    {
        if (self::$DBConnect === null) {
            self::connect();
        }

        if ($res = mysqli_query(self::$DBConnect, $mysqlQuery)) {
            $row = mysqli_fetch_assoc($res);
            if ($row) {
                return current($value);
            }
        }

        return false;
    }

    public static function status(): false|string
    {
        if (self::$DBConnect === null) {
            return 'Not connected';
        } else {
            return mysqli_stat(self::$DBConnect);
        }
    }

    /**
     * @return self
     */
    public static function getInstance(): self
    {
        if (self::$_instance != null) {
            return self::$_instance;
        }

        self::$_instance = new self;
        return self::$_instance;
    }
}