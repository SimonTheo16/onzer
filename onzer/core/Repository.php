<?php

    abstract class Repository
    {
        private static ?PDO $pdo = null;

        protected static function getPdo(): PDO
        {
            if (self::$pdo === null) {
                $dsn = 'pgsql:host=' . DB_HOST . ';dbname=' . DB_NAME;

                self::$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            }

            return self::$pdo;
        }
    }

?>