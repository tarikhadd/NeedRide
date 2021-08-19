<?php

namespace Tarik;

class Profile extends Database
{
    public $profile_stock = '../files/images/profile/profile.jpg';
    public function getdata()
    {
        if(isset($_GET['profile_id']))
        {
            $ide = $_GET['profile_id'];
            $id = (int)$ide;
            if(!is_numeric($ide))
            {
                exit();
            }

            $sql = "SELECT * FROM users WHERE id = :id";
            $stmt = $this->connect()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $results = $stmt->fetch(\PDO::FETCH_ASSOC);
            if($results)
            {
                return $results;
            }


        }
    }

    public function gettransports()
    {
        if(isset($_GET['profile_id']))
        {
            $ide = $_GET['profile_id'];
            $id = (int)$ide;
            if(!is_numeric($ide))
            {
                exit();
            }

            $sql = "SELECT * FROM transports WHERE user_id = :id ORDER BY date DESC LIMIT 3";
            $stmt = $this->connect()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            if($results)
            {
                return $results;
            }
            if(!$results)
            {
                return false;
            }



        }
    }

    public function getimg()
    {
        if(isset($_GET['profile_id']))
        {
            $ide = $_GET['profile_id'];
            $id = (int)$ide;
            if(!is_numeric($ide))
            {
                exit();
            }

            $sql = "SELECT * FROM profile_img WHERE user_id = :id";
            $stmt = $this->connect()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $results = $stmt->fetch(\PDO::FETCH_ASSOC);
            if($results)
            {
                return $results['image'] ;
            }
            if(!$results)
            {
                return $this->profile_stock;
            }


        }
    }




}