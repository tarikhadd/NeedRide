<?php
include('../vendor/autoload.php');
session_start();



$transports = new \Tarik\Transports();
$transports->getTransports();


?>

<?php include('./page-parts/header.php')  ?>


<section class="main-section d-flex justify-content-center align-items-center w-100">

    <div class="d-none">
        <form method="" action="<?php //$transports->getTransports(); 
                                ?>">

        </form>
    </div>
    <div class="search">
        <form method="post" action="<?php $transports->getTransports(); ?>">
            <div class="form-floating mb-3">
                <input type="text" class="form-control shadow" name="from" id="from" placeholder="Odakle idem">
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
            <div class="text"></div>

            <button type="submit" name="search" class="btn btn-primary position-relative">Pretraži</button>
        </form>
    </div>

   
</section>


<?php include('./page-parts/footer.php') ?>