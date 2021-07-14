<?php

include('../vendor/autoload.php');

$login= new \Tarik\Login();

session_start();
ob_start();

?>

<?php
 if(isset($_SESSION["name"])):
?>

<?php include('./page-parts/header.php') ?>

<section class="transports d-flex justify-content-center">
    <div class="container row mt-5 d-flex justify-content-center align-items-center">
        <div class="bg-light p-4">
            <h3>Prijevoz od Tarik Hadzic</h3>
            <hr>
            <h4>Putuje iz Cazina u Ljubljanu</h4>
            <hr>
            <h4>Cijena prevoza je: 15eur</h4>
            <hr>
            <h4>Rating je: 4.7</h4>
            <hr>
            <h4>Polazak je u: 15:00h</h4>
            <hr>
            <h4>Datum: 15.04.2021.</h4>
            <hr>
            <h4>Vozilo je: Golf 2</h4>
            <hr>
            <h4>
                Zakaži prijevoz na: 06043553231
            </h4>
            <hr>
            <a href="user-public.php">
                <h4>Pogledajte profil od Tarik</h4>
            </a>

        </div>
    </div>
</section>

<?php include('./page-parts/footer.php') ?>

<?php
endif;

if(!isset($_SESSION["name"]))
{
    header("location: needride.php");
    exit();
}
?>