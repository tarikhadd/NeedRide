<?php

namespace Tarik;

class EditAdd extends Database{

    public function infoAdd()
    {

            if (isset($_POST['info'])) {

                if (isset($_GET['profile_id'])) {

                    $ide = $_GET['profile_id'];

                }

                $name = $_POST['name'];
                $surname = $_POST['surname'];
                $tel = $_POST['tel'];
                $bio = $_POST['biog'];

                $id = (int)$ide;

                if (!is_numeric($ide)) {
                    exit();
                }

                $sql = "UPDATE users SET name = :name, surname = :surname, tel = :tel, bio = :bio  WHERE id = :id";
                $stmt = $this->connect()->prepare($sql);
                $stmt->bindValue(':id', $id);
                $stmt->bindValue(':surname', $surname);
                $stmt->bindValue(':name', $name);
                $stmt->bindValue(':tel', $tel);
                $stmt->bindValue(':bio', $bio);
                $stmt->execute();
                header("location: user-info.php?profile_id=$id");
                exit();
            }

       
    }

    public function addProfilePic()
    {
        if (isset($_POST['img'])) {

            if (isset($_GET['profile_id'])) {

                $ide = $_GET['profile_id'];

            }

            $img = $_FILES['pic'];
            $id = (int)$ide;
            $max = 1200000;

            if (!is_numeric($ide)) {
                exit();
            }

            if(!is_dir('../files/images'))
            {
                mkdir('../files/images');
            }

            $ext = strtolower(pathinfo($_FILES['pic']['name'], PATHINFO_EXTENSION));

            
            if (!in_array($ext, ["jpg", "png"])) 
            {
            header("location: user-info.php?profile_id=$id&status=extensionfalse");
            exit("$ext not allowed.");
            };

            
            if ($_FILES['pic']['size'] > $max) 
            {
                exit("Uploaded file is over $max bytes.");
            }

                
           
                $sql = "SELECT * FROM  profile_img  WHERE user_id='$id'";
                $statement = $this->connect()->prepare($sql);
                $statement->execute();
                $results = $statement->fetch();
                if ($results) 
            {
                $imagePath = '../files/images/'.$this->randName(8).'/'.$img['name'];
                mkdir(dirname($imagePath));
                move_uploaded_file($img['tmp_name'], $imagePath);
                
                $sql = "DELETE  FROM profile_img WHERE user_id = $id";
                $stmt = $this->connect()->prepare($sql);
                $stmt->execute();

                $sql = "INSERT INTO  profile_img(user_id,image) 
                VALUES (:user_id,:image)";
                $statement = $this->connect()->prepare($sql);
                $statement->bindValue(':user_id', $id);
                $statement->bindValue(':image', $imagePath);
                $statement->execute();
                header("location: user-info.php?profile_id=$id&successupdated");
                exit();
            } else 
            {
                $imagePath = '../files/images/'.$this->randName(8).'/'.$img['name'];
                mkdir(dirname($imagePath));
                move_uploaded_file($img['tmp_name'], $imagePath);

                $sql = "INSERT INTO  profile_img(user_id,image) 
                VALUES (:user_id,:image)";
                $statement = $this->connect()->prepare($sql);
                $statement->bindValue(':user_id', $id);
                $statement->bindValue(':image', $imagePath);
                $statement->execute();
                header("location: user-info.php?profile_id=$id&status=successfulyadded");
                exit();
            }
            
        }

    }



    public function rules()
    {

            if (isset($_POST['rules'])) {

                if (isset($_GET['profile_id'])) {

                    $ide = $_GET['profile_id'];

                }else
                {
                    exit();
                }

                $rule1 = $_POST['rule1'];
                $rule2 = $_POST['rule2'];
                $rule3 = $_POST['rule3'];

                $id = (int)$ide;

                if (!is_numeric($ide)) {
                    exit();
                }

                $sql = "SELECT * FROM user_rules WHERE user_id = :id";
                $statement = $this->connect()->prepare($sql);
                $statement->bindValue(':id',$id);
                $statement->execute();
                $results = $statement->fetch();
                if(!$results)
                {
                    $sql = "INSERT INTO user_rules(user_id,rule1,rule2,rule3) 
                    VALUES ('$id','$rule1','$rule2','$rule3')";
                    $statement = $this->connect()->prepare($sql);
                    $statement->execute();
                    header("location: user-info.php?profile_id=$id&status=successfulyadded");
                    exit();
                }else
                {
                    $sql = "UPDATE user_rules SET user_id = $id, rule1 = '$rule1', rule2 = '$rule2', rule3 = '$rule3'  WHERE user_id = $id";
                    $stmt = $this->connect()->prepare($sql);
                    $stmt->execute();
                    header("location: user-info.php?profile_id=$id&status=successfulyupdated");
                    exit();
                }

                // $sql = "INSERT INTO user_rules(user_id,rule1,rule2,rule3) 
                // VALUES (1,'$rule1','$rule2','$rule3')";
                // $statement = $this->connect()->prepare($sql);
                // $statement->execute();
                // header("location: user-info.php?profile_id=$id&status=successfulyadded");
                // exit();
            }

       
    }

    public function getrules()
    {



        if (isset($_GET['profile_id'])) {

            $ide = $_GET['profile_id'];
        } else {
            exit();
        }

        $id = (int)$ide;

        if (!is_numeric($ide)) {
            exit();
        }

        $sql = "SELECT * FROM user_rules WHERE user_id = :id";
        $statement = $this->connect()->prepare($sql);
        $statement->bindValue(':id',$id);
        $statement->execute();
        $results = $statement->fetch();

        if ($results) 
        {
            return $results;
        }

    }


    public function car()
    {

            if (isset($_POST['car'])) {

                if (isset($_GET['profile_id'])) {

                    $ide = $_GET['profile_id'];

                }else
                {
                    exit();
                }

                $car = $_POST['carname'];
                $model = $_POST['model'];

                $id = (int)$ide;

                if (!is_numeric($ide)) {
                    exit();
                }

                $sql = "SELECT * FROM car WHERE user_id = :id";
                $statement = $this->connect()->prepare($sql);
                $statement->bindValue(':id',$id);
                $statement->execute();
                $results = $statement->fetch();
                if(!$results)
                {
                    $sql = "INSERT INTO car(user_id,carname,model)
                    VALUES ($id,'$car','$model')";
                    $statement = $this->connect()->prepare($sql);
                    $statement->execute();
                    header("location: user-info.php?profile_id=$id&status=successfulyadded");
                    exit();
                }else
                {
                    $sql = "UPDATE car SET user_id = $id, carname = '$car', model = '$model'WHERE user_id = $id";
                    $stmt = $this->connect()->prepare($sql);
                    $stmt->execute();
                    header("location: user-info.php?profile_id=$id&status=successfulyupdated");
                    exit();
                }
            }

       
    }


    public function getcar()
    {



        if (isset($_GET['profile_id'])) {

            $ide = $_GET['profile_id'];
        } else {
            exit();
        }

        $id = (int)$ide;

        if (!is_numeric($ide)) {
            exit();
        }

        $sql = "SELECT * FROM car WHERE user_id = :id";
        $statement = $this->connect()->prepare($sql);
        $statement->bindValue(':id',$id);
        $statement->execute();
        $results = $statement->fetch();

        if ($results) 
        {
            return $results;
        }

    }



    public function randName($n) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
      
        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }
      
        return $randomString;
    }

}