<?php
session_start();
include('../vendor/autoload.php');

$transportinfo = new \Tarik\Transports();
$info = $transportinfo->singleTransport();




?>

<?php
if (isset($_SESSION["name"])) :
?>

    <?php include('./page-parts/header.php') ?>

    <section class="transports d-flex justify-content-center">
        <div class="container mt-5 d-flex  justify-content-center align-items-center">
            <div class="bg-light p-4 row mx-2">
                <h3>Prijevoz od <?php echo $info['name']; ?></h3>
                <hr>
                <div class="col-lg-6 ">
                    <h4>Putuje iz <?php echo $info['from_where']; ?> u <?php echo $info['to_where']; ?></h4>
                    <hr>
                    <h4>Cijena prevoza je: </h4>
                    <hr>
                    <h4>Rating je: <?php ?></h4>
                    <hr>
                    <h4>Slobodnih mjesta: <?php echo $info['seats']; ?></h4>
                    <hr>
                </div>

                <div class=" col-lg-6">
                    <h4>Polazak je u: <?php echo $info['time']; ?></h4>
                    <hr>
                    <h4>Datum: <?php echo $info['date']; ?></h4>
                    <hr>
                    <h4>Vozilo je: </h4>
                    <hr>
                    <h4>
                        Zakaži prijevoz na: 
                    </h4>
                    <hr>
                </div>

                <div class="col-12 d-flex justify-content-center">
                    <a href="user-public.php?public_view_id=<?php echo $info['user_id']; ?>">
                        <h4>Pogledajte profil od <?php echo $info['name']; ?></h4>
                    </a>
                </div>


            </div>
        </div>
    </section>

    <?php include('./page-parts/footer.php') ?>

<?php
endif;

if (!isset($_SESSION["name"])) {
    header("location: login.php");
    exit();
}
?>