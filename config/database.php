<?php
declare(strict_types=1);

/**
 * PDO MySQL Singleton Connection (UTF8MB4 for Bengali Unicode support)
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct(array $dbConfig)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $dbConfig['host'],
            $dbConfig['port'],
            $dbConfig['name'],
            $dbConfig['charset']
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => sprintf(
                "SET NAMES %s COLLATE %s",
                $dbConfig['charset'],
                $dbConfig['collation']
            ),
        ];

        $this->connection = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'], $options);
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            $config = require CONFIG_PATH . '/config.php';
            self::$instance = new self($config['db']);
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    private function __clone() {}
}
