<?php

namespace Tarik;

class PublicData extends Database
{
    public $profile_stock = '../files/images/profile/profile.jpg';

    public function getdatapublic()
    {
        if(isset($_GET['public_view_id']))
        {
            $ide = $_GET['public_view_id'];
            $id = (int)$ide;
            if(!is_numeric($ide))
            {
                exit();
            }

            $sql = "SELECT name,surname,city,age,tel,bio,rating FROM users WHERE id = :id";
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

    public function img()
    {
        if(isset($_GET['public_view_id']))
        {
            $ide = $_GET['public_view_id'];
            $id = (int)$ide;
            if(!is_numeric($ide))
            {
                exit();
            }

            $sql = "SELECT image FROM profile_img WHERE user_id = :id";
            $stmt = $this->connect()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $results = $stmt->fetch(\PDO::FETCH_ASSOC);
            if($results)
            {
                return $results['image'];
            }
            if(!$results)
            {
                return $this->profile_stock;
            }


        }
        
    }

    public function userRules()
    {
        if(isset($_GET['public_view_id']))
        {
            $ide = $_GET['public_view_id'];
            $id = (int)$ide;
            if(!is_numeric($ide))
            {
                exit();
            }

            $sql = "SELECT * FROM user_rules WHERE user_id = :id";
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

    public function activeTransports()
    {
        if(isset($_GET['public_view_id']))
        {
            $ide = $_GET['public_view_id'];
            $id = (int)$ide;
            if(!is_numeric($ide))
            {
                exit();
            }

            $sql = "SELECT * FROM transports WHERE user_id = :id ORDER BY id DESC LIMIT 4";
            $stmt = $this->connect()->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            if($results)
            {
                return $results;
            }
            if (!$results)
            {
                return false;
            }


        }
    }
}