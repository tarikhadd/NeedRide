<?php

include('../vendor/autoload.php');

$login= new \Tarik\Login();

session_start();

?>

<?php
 if(!isset($_SESSION["name"])):
?>


<?php include('./page-parts/header.php') ?>


<section class="transports d-flex justify-content-center align-items-center">

        <div class="card p-4 login" style="height: fit-content;">
            <h4 class="text-center w-100 mb-4">Log in</h4>
            <form class="" id="login" action="<?php $login->login(); ?>" method="post">
                <div class="form-floating mb-3">
                    <input type="email" name="email" id="email" class="form-control shadow" placeholder="primjer@primjer.com">
                    <label>Email</label>
                    <p class="text-danger" id="emailerror"></p>
                </div>
                <div class="form-floating">
                    <input type="password" name="password" id="pass" class="form-control shadow-lg" placeholder="password">
                    <label>Password</label>
                    <p class="text-danger" id="passerror"></p>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 mb-3">Log in</button>

                <a href="register.php" class="text-dark text-decoration-none ">Nemate račun? Registrijate se</a>
            </form>
        </div>


    </section>

    <script src="../resources/JS/login.js"></script>




<?php include('./page-parts/footer.php') ?>

<?php
endif;

if(isset($_SESSION["name"]))
{
    header("location: needride.php");
}
?>