<?php

namespace Tarik;
use \PDO;

class Transports extends Database
{

    public function getTransports()
    {
        if (isset($_GET['from']) && isset($_GET['where']) && isset($_GET['date'])) {
            $from = $_GET['from'];
            $where = $_GET['where'];
            $date = $_GET['date'];

            if (!empty($from) && !empty($where) && !empty($date) ) {
                // $sql = "SELECT * FROM transports WHERE from_where = '$from' AND to_where = '$where' AND date = '$date' ";
                // $stmt = $this->connect()->prepare($sql);
                // $stmt->execute();
                // $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                header("location: ../views/transports.php?from=$from&where=$where&date=$date");
            } 
            else 
            {
                header('location: ../views/needride.php?error=noresults');
            }

           
        }

        // return $results;
    }

    public function transports()
    {
        if (isset($_GET['from']) && isset($_GET['where']) && isset($_GET['date'])) {
            $from = $_GET['from'];
            $where = $_GET['where'];
            $date = $_GET['date'];
            list($y, $m, $d) = explode("-", $date);
            $now = new \DateTime();

            if (preg_match("/[^A-Za-z]/", $from)) {
                header('location: ../views/needride.php?error=onlyletters');
                exit();
            }
            else if (preg_match("/[^A-Za-z]/", $where)) {
                header('location: ../views/needride.php?error=onlyletters');
                exit();
            }
 
            if(checkdate($m,$d,$y)=== false) {
                header('location: ../views/needride.php?error=dateinvalid');
                exit();
            }

            // if($date < $now) {
            //     header('location: ../views/needride.php?error=dateold');
            //     exit();
            // }

            $sql = "SELECT * FROM transports WHERE from_where = '$from' AND to_where = '$where' AND date = '$date' ";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if($results)
            {
                return $results;
            }
            else
            {
                echo "
                <div class='alert alert-danger'>
                Nema prijevoza u trazenoj ruti
                </div>";
                exit();
            }
        }        
        else{
             exit();
        }

    }

}