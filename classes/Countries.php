<?php

namespace Tarik;
use \PDO;

class Countries extends Database
{

    public function fetchNames()
    {
        $sql = 'SELECT * FROM countries';
        $statement = $this->connect()->prepare($sql);
        $statement->execute();
        $results = $statement->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($results))
        {
            return $results;
        }else
        {
            echo "
            <div class='alert alert-danger'>
            Nema prijevoza u trazenoj ruti
            </div>";
        }
    }
}