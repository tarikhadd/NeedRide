<?php
require_once '../vendor/autoload.php';
session_start();
// $test = new \Tarik\Test();
// $test->testt();

$data = new \Tarik\PublicData();
$infodata = $data->getdatapublic();

$profileimg = $data->img();

$userRules = $data->userRules();

$transports = $data->activeTransports();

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
                            <img src="<?php echo $profileimg ?>" alt="">

                        </div>
                        <h3><?php echo $infodata['name']; ?> <?php echo $infodata['surname']; ?></h3>

                    </div>
                </div>

            </div>
        </div>

        <div class="row w-100 d-flex justify-content-between">
            <div class="col-lg-4">
                <div class="d-flex flex-column mb-4">
                    <h4>O <?php echo $infodata['name']; ?></h4>
                    <hr>
                    <p>Dolazi iz <?php echo $infodata['city']; ?></p>
                    <p>Ima <?php echo $infodata['age']; ?>. godina</p>
                    <p><?php echo $infodata['bio']; ?></p>

                </div>
                <hr>
                <div class="d-flex flex-column mb-4">
                    <p>Br.tel: <?php echo $infodata['tel']; ?></p>
                    <p>Rating <?php echo $infodata['rating']; ?></p>
                </div>

                <div class="d-flex flex-column mb-4">
                    <hr>
                    <p>PRAVILA U VOZNJI</p>
                    <p><?php echo $userRules['rule1']; ?></p>
                    <p><?php echo $userRules['rule2']; ?></p>
                    <p><?php echo $userRules['rule3']; ?></p>

                </div>
                <div class="d-flex flex-column mb-4">
                    <hr>
                </div>
            </div>

            <div class="col-lg-7">
                <div>
                    <h4 class="">
                        <i class="fas fa-car"></i>
                        PRIJEVOZI
                    </h4>
                </div>
                <?php 

                if(!($transports===false)):
                
                foreach($transports as $activeTransports) : ?>
                    <a href="single-transport.php?id=<?php echo $activeTransports['id']; ?>" class="text-decoration-none">
                    <div class="col-12 d-flex mb-4  flex-column bg-light p-3  text-dark rounded-3 transports-col">
                            <div class="d-flex justify-content-between text-dark w-100 row">
                                <div class="col-5">
                                    <h4><?php echo $activeTransports['from_where']; ?></h4>
                                    <!-- <p>Cazin</p> -->
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center">
                                    <i style="transform: scale(1.4);" class="fas fa-arrow-circle-right"></i>
                                </div>
                                <div class="col-5 ">
                                    <h4><?php echo  $activeTransports['to_where']; ?></h4>
                                    <!-- <p>City</p> -->
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <!-- <a href="#" class="text-decoration-none text-dark">Tarik Hadzic</a> -->
                                    <p><?php echo $activeTransports['time']; ?></p>
                                </div>
                                <div>
                                    <p class="m-0"><i class="fas fa-star"></i> 4.7</p>
                                    <p><?php echo $activeTransports['date']; ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
                <?php
                endif;
                ?>
                <div>
                    <button class="btn btn-primary disabled mt-5">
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