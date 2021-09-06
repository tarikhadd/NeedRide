<?php

require "../vendor/autoload.php";
session_start();
ob_start();


use Tarik\Profile;
use Tarik\EditAdd;


$user = new Profile();
$data = $user->getdata();
$img =  $user->getimg();
// OVO JE KLASA PROFIL I VIDIS OVDJE ONA VUCE SLIKU I O USERU

$transports = new Profile();
$t = $transports->gettransports();
// METODE KOJE PRIKAZUJU TRANSPORTE KOJE SI OBJAVIO

$about = new EditAdd();
$rules = $about->getrules();
// METODE KOJE POKAZUJU USER INFO

?>

<?php
if (isset($_SESSION["name"])) :
?>


    <?php include('./page-parts/header.php') ?>

    <section class="user d-flex justify-content-center align-items-center bg-dark position-relative">

        <div style="z-index: 1;" class="m-3 shadow hide toast position-absolute align-items-center top-0 end-0" id="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="p-3 d-flex align-items-center justify-content-between bg-light text-dark">
                <p class="mb-0">Ukoliko želite urediti profil, u gornjem desnom uglu imate ikonu profila koja će vas uputiti</p>
                <button type="button" class="btn-light btn-close" id="dismiss" aria-label="Close"></button>
            </div>
        </div>

        <div style="z-index: 2;" class="m-3 mt-5 shadow hide toast position-absolute align-items-center top-0 end-0" id="toast-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="p-3 d-flex align-items-center justify-content-between bg-light text-dark">
                <p class="mb-0">Ukoliko želite dodati novi prijevoz, kliknite na ikonu u obliku automobila.</p>
                <button type="button" class="btn-light btn-close" id="dismiss-2" aria-label="Close"></button>
            </div>
        </div>

        <div class="container-sm user-profile text-light bg-dark d-flex flex-column align-items-center">

            <div class="row w-100 mt-4">
                <div class="col-12 d-flex justify-content-between">
                    <h4 class="fw-lighter">PROFIL</h4>
                    <button type="button" class="btn btn-dark bg-transparent border-none mx-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fas fa-car fa-3x"></i></a>
                    </button>
                    
                </div><hr>
            </div>
            <div class="row mt-5">
                <div class="col-8 w-100">
                    <div class="row mb-5">
                        <div class="col-12 d-flex flex-column align-items-center">
                            <div class="mb-4" style="text-align: center;">
                                <img class="" src="<?php echo $img; ?>" alt="">

                            </div>

                            <h3><?php
                                echo $data['name'];
                                echo ' ';
                                echo $data['surname'];
                                ?></h3>

                        </div>
                    </div>

                </div>
            </div>

            <div class="row w-100 d-flex justify-content-between">
                <div class="col-lg-4">
                    <div class="d-flex flex-column mb-4">
                        <a type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            <h4>PONUDI PRIJEVOZ</h4>
                        </a>
                        <hr>
                        <a href="#" class="text-decoration-none mb-4 text-light"><i class="fas fa-car"></i> Objavi novi prijevoz</a>
                    </div>
                    <div class="d-flex flex-column">
                        <h4>VERIFIKUJ SVOJ PROFIL</h4>
                        <hr>
                        <a href="#" class="text-decoration-none mb-4">Potvrdi email</a>
                        <a href="#" class="text-decoration-none mb-4">Potvrdi tel</a>
                    </div>
                    <div class="d-flex flex-column mt-5">
                        <a href="user-info" class="text-light text-decoration-none">
                            <h4 class="mb-4">TVOJE INFORMACIJE</h4>
                        </a>
                        <a href="user-info" class="text-decoration-none mt-2 mb-0 text-light">O TEBI</a>
                        <hr class="mt-0 mb-4 text-light">
                        <p class="text-light">- <?php echo $data['bio']; ?></p>
                        <p class="text-decoration-none mt-2 mb-0">TVOJE RESTRIKCIJE/PRAVILA</p>
                        <hr class="text-light mt-0 mb-4">
                        <p class="text-light">- <?php echo $rules['rule1'] ?></p>
                        <p class="text-light">- <?php echo $rules['rule2'] ?></p>
                        <p class="text-light">- <?php echo $rules['rule3'] ?></p>

                    </div>
                </div>

                <div class="col-lg-7">
                    <div>
                        <h4>
                            <i class="far fa-envelope"></i>
                            Tvoje poruke
                        </h4>
                        <p class="fs-4 bg-light text-dark d-flex justify-content-center">Ova opcija trenutno nije dostupna.</p>
                        <!-- <ul class="list-group bg-dark text-light">
                            <li class="list-group-item mb-1">An item</li>
                            <li class="list-group-item mb-1">An item</li>
                            <li class="list-group-item mb-1">An item</li>
                        </ul> -->
                    </div>

                    <div>
                        <h4 class="mt-5">
                            <i class="fas fa-car"></i>
                            TVOJI PRIJEVOZI
                        </h4>
                    </div>
                    <?php

                    if (!($t === false)) :
                        foreach ($t as $transport) : ?>
                            <div class="col-12 d-flex mb-4  flex-column bg-light p-3  text-dark rounded-3 transports-col">
                                <div class="d-flex justify-content-between text-dark w-100 row">
                                    <div class="col-5">
                                        <h4><?php echo $transport['from_where']; ?></h4>
                                        <!-- <p>Cazin</p> -->
                                    </div>
                                    <div class="col-2 d-flex justify-content-center align-items-center">
                                        <i style="transform: scale(1.4);" class="fas fa-arrow-circle-right"></i>
                                    </div>
                                    <div class="col-5 ">
                                        <h4><?php echo  $transport['to_where']; ?></h4>
                                        <!-- <p>City</p> -->
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <!-- <a href="#" class="text-decoration-none text-dark">Tarik Hadzic</a> -->
                                        <p><?php echo $transport['time']; ?></p>
                                    </div>
                                    <div>
                                        <p class="m-0"><i class="fas fa-star"></i> 4.7</p>
                                        <p><?php echo $transport['date']; ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>


    <script src="../resources/JS/toast.js"></script>
    <?php include('./page-parts/footer.php') ?>

<?php
endif;

if (!isset($_SESSION["name"])) {
    header("location: needride.php");
}
?>