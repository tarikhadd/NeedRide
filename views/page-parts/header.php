<?php

use Tarik\Login;

$logout = new Login();



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../resources/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../resources/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Document</title>
</head>

<body>

    <nav class="bg-dark">
        <div class="container w-100 h-100 text-light d-flex justify-content-between align-items-center">
            <div class="">
                <a href="needride.php" class="text-decoration-none text-light">
                    <h4 class="m-0">Trebaš prijevoz?</h4>
                </a>
            </div>
            <div class="w-25 d-flex justify-content-evenly options align-items-center">
                <?php
                if (!isset($_SESSION['name'])) :
                ?>
                    <a class="fs-5 text-decoration-none  text-light" href="login.php">Log in</a>
                    <a class="fs-5 text-decoration-none  text-light" href="register.php">Register</a>
                    <a class="fs-5 text-decoration-none  text-light" href="#"><i class="fas fa-car"></i></a>



                <?php
                endif;
                ?>

                <?php
                if (isset($_SESSION['name'])) :
                ?>

                    <button type="button" class="btn btn-dark bg-transparent border-none" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    <i class="fas fa-car fa-3x"></i></a>
                    </button>


                    <div class="dropdown">
                        <a class="fs-5 text-decoration-none  text-light" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user fa-2x"></i>
                            <i class="fas fa-angle-down"></i>
                        </a>

                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">

                            <li class="p-2"><a class="dropdown-item px-4 " href="user.php?profile_id=<?php echo $_SESSION['id'] ?>">
                                    <i class="fas fa-user"></i>
                                    Moj profil</a>
                            </li>
                            <li class="p-2"><a class="dropdown-item px-4 mb-2" href="#">
                                    <i class="fas fa-car"></i>
                                    Tvoji prijevozi</a>
                            </li>
                            <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="user-info.php?profile_id=<?php echo $_SESSION['id'] ?>"">
                                  <i class=" fas fa-info-circle"></i>
                                    Tvoje informacije</a>
                            </li>
                            <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="inbox.php?profile_id=<?php echo $_SESSION['id'] ?>"">
                                    <i class=" far fa-envelope"></i>
                                    Poruke</a>
                            </li>
                            <!-- <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="user.php">
                        <i class="fas fa-key"></i>
                                Zamjeni lozinku</a>
                        </li> -->
                            <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="user-public.php?public_view_id=<?php echo $_SESSION['id'] ?>">
                                    <i class="far fa-eye"></i>
                                    Javni prikaz</a>
                            </li>

                            <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="logout.php">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Odjavi se</a>
                            </li>


                    </div>


                    <?php
                    require "add-transport.php";
                    ?>
                <?php
                endif;
                ?>
            </div>

        </div>
    </nav>