<?php 

session_start();

include('../vendor/autoload.php');

$countries = new \Tarik\Countries();
// var_dump($countries->fetchNames());

$transports = new \Tarik\Transports();
$transports->getTransports();


?>

<?php include('./page-parts/header.php')  ?>



<section class="main-section d-flex justify-content-center align-items-center">

    <div class="search">
        <form method="POST" action="<?php $transports->getTransports(); ?>" class="">
            <div class="form-floating mb-3">
                <input type="text" class="form-control shadow" id="floatingInput" name="from" placeholder="Odakle idem">
                <label for="floatingInput">Odakle idem</label>
            </div>
            <div class="form-floating">
                <input type="text" class="form-control shadow-lg mb-3" id="where" name="where" placeholder="Gdje trebam">
                <label for="ehere">Gdje trebam</label>
            </div>
            <div class="form-floating">
                <input type="date" class="form-control shadow-lg mb-3" id="date" name="date" placeholder="date">
                <label for="date">Kad?</label>
            </div>

            <button type="submit" name="search" class="btn btn-primary position-relative">Pretraži</button>
            <!-- <a href="transports.php" class="btn btn-primary position-relative w-100">Traži</a> -->
        </form>
    </div>

</section>









<?php include('./page-parts/footer.php') ?>