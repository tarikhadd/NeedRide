<?php
require_once '../vendor/autoload.php';
session_start();
// $test = new \Tarik\Test();
// $test->testt();
?>

<?php
 if(isset($_SESSION["name"])):
?>

<?php include('./page-parts/header.php') ?>

<section class="user d-flex justify-content-center align-items-center bg-dark">
    <div class="container-sm user-profile text-light bg-dark d-flex flex-column align-items-center">


        <div class="row w-100 mt-4">
            <div class="col-12">
                <h4 class="fw-lighter">PROFIL</h4>
                <hr>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-8 w-100">
                <div class="row mb-5">
                    <div class="col-12 d-flex flex-column align-items-center">
                        <div class="mb-4">
                            <img src="https://cdn.mos.cms.futurecdn.net/6h8C6ygTdR2jyyUxkALwsc-1200-80.jpg" alt="">

                        </div>

                        <h3>User user</h3>

                    </div>
                </div>

            </div>
        </div>

        <div class="row w-100 d-flex justify-content-between">
            <div class="col-lg-4">
                <div class="d-flex flex-column mb-4">
                    <h4>O Tariku</h4>
                    <hr>
                    <p>Dolazi iz Cazina</p>
                    <p>Ima 21. godinu</p>

                </div>
                <div class="d-flex flex-column mb-4">
                    <h4>Rating</h4>
                    <hr>
                    <p>4.7</p>

                </div>
            </div>

            <div class="col-lg-7">
                <div>
                    <h4 class="mt-5">
                        <i class="fas fa-car"></i>
                        AKTIVNI PRIJEVOZI
                    </h4>
                </div>
                <?php for ($i = 0; $i < 2; $i++) : ?>
                    <div class="col-12 d-flex mb-4  flex-column bg-light p-3  text-dark rounded-3 transports-col">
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
                    </div>
                <?php endfor; ?>
                <div>
                    <button class="btn btn-primary">
                        <i class="far fa-envelope"></i>
                        Pošalji poruku
                    </button>
                </div>
            </div>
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