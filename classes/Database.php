<?php

namespace Tarik;
include ('../config/config.php');

class Database{

    private $dbHost = DB_HOST;
    private $dbUser = DB_USER;
    private $dbPass = DB_PASS;
    private $dbName = DB_NAME;

    public function connect()
    {

        $connection = 'mysql:host=' . $this->dbHost . ';dbname=' . $this->dbName;

        try {
            $pdo = new \PDO($connection, $this->dbUser, $this->dbPass);
            $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);

            if ($pdo) {
                return $pdo;
            }
        } catch (\PDOException $e) {
            echo $e->getMessage();
        }
    }




    
}