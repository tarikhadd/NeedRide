<?php

namespace Tarik;

class Login extends Database
{
    public function login()
    {
        if (isset($_POST['login']))
        {
            $email = $_POST['email'];
            $password = $_POST['password'];

            if (empty($email) || empty($password) )
            {
                header('location:../views/login.php?error=loginfields');
                exit();
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                header('location: ../views/login.php?error=loginemail');
                exit();
            }

            if (!preg_match("/^[a-zA-Z0-9 .\/]*$/",$password))
            {
                header('location:../views/login.php?error=logincharacters');
                exit();
            }

            if (strlen($password) < 6)
            {
                header('location:../views/login.php?error=logincharacterslen');
                exit();
            } 

            $sql = "SELECT * FROM users WHERE email=:email";
            $statement = $this->connect()->prepare($sql);
            $statement->bindValue(':email', $email);
            $statement->execute();
            $results = $statement->fetch();
            $name = $results["name"];
            $id = $results["id"];

            if (!$results)
            {
                header('location:../views/login.php?error=emailfalse');
                exit();
            }

            $verify=password_verify($password, $results['password']);

            if ($verify) {
                session_start();
                $_SESSION["name"]= $name;
                $_SESSION['id'] = $id;
                header("location:../views/user.php?profile_id=$id");
                exit();
                
            } else{
                header('location:../views/login.php?error=no');
                exit();
            }


        }
    }

    public function logout()
    {
        header("location:../views/logout.php");
        exit();

    }
}