<?php

namespace Tarik;

class Register extends Database
{

    public function register()
    {
        if (isset($_POST['register']))
        {
            $name = $_POST['name'];
            $surname = $_POST['surname'];
            $email = $_POST['email'];
            $years = $_POST['years'];
            $city = $_POST['city'];
            $password = $_POST['password'];

            

            // Query the database for username and password
            // ...

           

            // Else, Redirect them back to the login page.


            if (empty($name) || empty($surname) || empty($city) || empty($years) || empty($email) || empty($password) )
            {
                header('location:../views/register.php?error=fillallfields');
                exit();
            }

            if ((preg_match("/[^A-Za-z]/", $name)) || (preg_match("/[^A-Za-z]/", $surname)) || (preg_match("/[^A-Za-z]/", $city))) {
                header('location:../views/register.php?error=lettersonly');
                exit();
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                header('location: ../views/register.php?error=emailinvalid');
                exit();
              }

            if (!is_numeric($years))
            {
                header('location:../views/register.php?error=yearsnumber');
                exit();
            }

            if ($years < 18 )
            {
                header('location:../views/register.php?error=tooyoung');
                exit();
            }

            if (!preg_match("/^[a-zA-Z0-9 .\/]*$/",$password))
            {
                header('location:../views/register.php?error=falsecharacters');
                exit();
            }

            if(empty($password))
            {
                header('location:../views/register.php?error=passwordempty');
                exit();
            }
            else if (strlen($password) < 6)
            {
                header('location:../views/register.php?error=passwordshort');
                exit();
            } 
            else
            {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            }

            // FIRST VALIDATION 

            $sql = "SELECT * FROM users WHERE email='$email'";
            $statement = $this->connect()->prepare($sql);
            $statement->execute();
            $results = $statement->fetch();
            $resultemail=$results['email'];
            
            if ($resultemail === $email)
            {
                header('location:../views/register.php?error=emailinuse');
                exit();
            }else

            // VALIDTATION END

            // Adding to database

            {
                $sql = "INSERT INTO users(name,surname,city,age,password,email,tel,bio,rating) 
                VALUES (:name,:surname,:city,:years,:hashed_password,:email,0,'empty',0)";
                $statement = $this->connect()->prepare($sql);
                $statement->bindValue(':name', $name);
                $statement->bindValue(':surname', $surname);
                $statement->bindValue(':city', $city);
                $statement->bindValue(':years', $years);
                $statement->bindValue(':hashed_password', $hashed_password);
                $statement->bindValue(':email', $email);
                $statement->execute();
                    
            
                header('location: ../views/login.php?status=uspjesno');
                exit();
            }
        

        }
    }

}