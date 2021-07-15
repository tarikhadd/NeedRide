<?php 

include('../vendor/autoload.php');

// $countries = new \Tarik\Countries();
// var_dump($countries->fetchNames());

$transports = new \Tarik\Transports();
ob_start();
session_start();
?>

<?php include('./page-parts/header.php') ?>


<section class="transports d-flex justify-content-center">
    <div class="container row mt-5 d-flex justify-content-center">
        <?php foreach($transports->transports() as $transport ): ?>
            <div class="col-lg-4 col-md-5 d-flex  flex-column bg-light p-3 m-3  text-dark rounded-3 transports-col">
                <a href="single-transport.php?id=<?php echo $transport['id']; ?>" class="text-decoration-none">
                    <div class="d-flex justify-content-between text-dark w-100 row">
                        <div class="col-5">
                            <h4>Bosna</h4>
                            <p>Cazin</p>
                        </div>
                        <div class="col-2 d-flex justify-content-center align-items-center">
                            <i style="transform: scale(1.4);" class="fas fa-arrow-circle-right"></i>
                        </div>
                        <div class="col-5 ">
                            <h4>Luxemburg</h4>
                            <p>City</p>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="#" class="text-decoration-none text-dark">Tarik Hadzic</a>
                            <p>17:00h</p>
                        </div>
                        <div>
                            <p class="m-0"><i class="fas fa-star"></i> 4.7</p>
                            <p>12.03.2021.</p>
                        </div>
                    </div>
                </a>
            </div>


        <?php endforeach; ?>

    </div>
</section>








<?php include('./page-parts/footer.php') ?>