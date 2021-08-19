<?php
ob_start();
include('../vendor/autoload.php');

// $countries = new \Tarik\Countries();
// var_dump($countries->fetchNames());

$transports = new \Tarik\Transports();

session_start();
?>

<?php include('./page-parts/header.php') ?>


<section class="transports d-flex justify-content-center">
    <div class="container row mt-5 d-flex justify-content-center">
        <?php foreach ($transports->transports() as $transport) : ?>
            <div class="col-lg-4 col-md-5 d-flex  flex-column bg-light p-3 m-3  text-dark rounded-3 transports-col">
                <a href="single-transport.php?search&id=<?php echo $transport['id']; ?>&search" class="text-decoration-none">
                    <div class="d-flex justify-content-between text-dark w-100 row">
                        <div class="col-5">
                            <h4><?php echo $transport['from_where']; ?></h4>
                            <!-- <p>Cazin</p> -->
                        </div>
                        <div class="col-2 d-flex justify-content-center align-items-center">
                            <i style="transform: scale(1.4);" class="fas fa-arrow-circle-right"></i>
                        </div>
                        <div class="col-5 ">
                            <h4><?php echo $transport['to_where']; ?></h4>
                            <!-- <p>City</p> -->
                        </div>
                    </div>
                    <div>
                        <div>
                            <a href="#" class="text-decoration-none text-dark"><?php echo $transport['name']; ?> <?php echo $transport['surname']; ?></a>
                            <p><?php echo $transport['time']; ?>h</p>
                        </div>
                        <div class="">
                            <p class="m-0"><i class="fas fa-star"></i><?php  ?>Rating</p>
                            <p><?php echo $transport['date']; ?></p>
                        </div>
                    </div>
                </a>
                
            </div>

        <?php endforeach; ?>

    </div>
</section>






<?php include('./page-parts/footer.php') ?>