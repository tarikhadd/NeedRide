<?php

namespace Tarik;
use \PDO;

class Transports extends Database
{

    public function getTransports()
    {
        if (isset($_POST['search'])) {
            $from = $_POST['from'];
            $where = $_POST['where'];
            $date = $_POST['date'];
            $id = 0;
            if (isset($_SESSION['id']))
            {
                $id = $_SESSION['id'];
            }

            if (!empty($from) && !empty($where) && !empty($date)) {
                // $sql = "SELECT * FROM transports WHERE from_where = '$from' AND to_where = '$where' AND date = '$date' ";
                // $stmt = $this->connect()->prepare($sql);
                // $stmt->execute();
                // $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                header("location: ../views/transports.php?search&profile_id=$id&from=$from&where=$where&date=$date");
            } else {
                header('location: ../views/needride.php?search&error=noresults');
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
            $dateuser = new \DateTime($date);

            if (preg_match("/[^A-Za-z]/", $from)) {
                header('location: ../views/needride.php?search&error=onlyletters');
                exit();
            }
            else if (preg_match("/[^A-Za-z]/", $where)) {
                header('location: ../views/needride.php?search&error=onlyletters');
                exit();
            }
 
            if(checkdate($m,$d,$y)=== false) {
                header('location: ../views/needride.php?search&error=dateinvalid');
                exit();
            }

            if($dateuser < $now) {
                header('location: ../views/needride.php?search&error=dateold');
                exit();
            }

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
                echo
                "<img style='max-width:462px;max-height:540px' class='img-fluid '
                src='../files/images/no_transports/392-3923516_minion-concerned-stuart-minion-png-transparent-png-removebg-preview.png' alt=''''>
                

                <div class='d-flex justify-content-center align-items-center'>
                <a href='needride.php?search' class='btn btn-lg btn-warning'>Nazad</a>
                </div>";
                exit();
            }
        } 

        else{
        header('location: ../views/needride?search.php');
        exit();
        } 

    }

  

    public function addTransport()
    {
        if (isset($_POST['addride'])) {

            if (isset($_GET['profile_id'])) {

                $ide = $_GET['profile_id'];

            }else
            {
                exit();
            }

            $from = $_POST['from'];
            $to = $_POST['to'];
            $date = $_POST['date'];
            $time = $_POST['time'];
            $seats = $_POST['seats'];
            $now = new \DateTime();
            $dateuser = new \DateTime($date);


            $id = (int)$ide;
            
            

            if (empty($from) && empty($to) && empty($date) && empty($time) && empty($seats) ) {
                
                header("location: ../views/user.php?profile_id=$id&status=fillallfileds");
                exit();
            }
            if (empty($seats) ) {
                
                header("location: ../views/user.php?profile_id=$id&status=fillallfileds");
                exit();
            } 
            if (empty($time) ) {
                
                header("location: ../views/user.php?profile_id=$id&status=fillallfileds");
                exit();
            } 
            if (empty($date) ) {
                
                header("location: ../views/user.php?profile_id=$id&status=fillallfileds");
                exit();
            } 
            if (empty($to)) {
                
                header("location: ../views/user.php?profile_id=$id&status=fillallfileds");
                exit();
            }  

            if($dateuser < $now) {
                header("location: ../views/user.php?profile_id=$id&status=date");
                exit();
            }

            if (!is_numeric($ide)) {
                exit();
            }

            $sql = "SELECT * FROM users WHERE id = :id";
            $statement = $this->connect()->prepare($sql);
            $statement->bindValue(':id',$id);
            $statement->execute();
            $results = $statement->fetch();
            if($results)
            {
                $name = $results['name'];
            $surname = $results['surname'];
            $tel = $results['tel'];
            $rating = $results['rating'];

            $sql = "INSERT INTO transports(user_id,name,surname,from_where,to_where,date,time,seats) 
            VALUES (:id,:name,:surname,:from, :to, :date, :time, :seats)";
            $statement = $this->connect()->prepare($sql);
            $statement->bindValue(':id',$id);
            $statement->bindValue(':name',$name);
            $statement->bindValue(':surname',$surname);
            $statement->bindValue(':from',$from);
            $statement->bindValue(':to',$to);
            $statement->bindValue(':date',$date);
            $statement->bindValue(':time',$time);
            $statement->bindValue(':seats',$seats);
            $statement->execute();
        
            header("location: user.php?profile_id=$id&status=successfulyadded");
            exit();
            }else
            {
                header("location: user.php?profile_id=$id&status=somethingwentwrong");
                exit();
            }
            


           
        }

    }

    public function singleTransport()
    {
        if(isset($_GET['id']))
        {
            $ide = $_GET['id'];
            $id = (int)$ide;

            if(is_numeric($id))
            {
                $sql = "SELECT * FROM transports WHERE id = :id ";
                $stmt = $this->connect()->prepare($sql);
                $stmt->bindValue(':id',$id);
                $stmt->execute();
                $results = $stmt->fetch(PDO::FETCH_ASSOC);
                if($results)
                {
                   return $results;
                }
                
            }
        }
    }

}