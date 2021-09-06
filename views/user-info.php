<?php

use Tarik\EditAdd;
use Tarik\Profile;

require_once '../vendor/autoload.php';
session_start();
ob_start();

$info = new Profile();
$data = $info->getdata();

$edit = new EditAdd();
$infoadd = $edit->infoAdd();
$addpic = $edit->addProfilePic();
$rules = $edit->rules();
$getrules = $edit->getrules();
$car = $edit->car();
$carname = $edit->getcar();
?>


<?php
if (isset($_SESSION["name"])) :
?>

    <?php include('./page-parts/header.php') ?>

    <section class="user-info bg-dark pt-4 position-relative">


        <div class="m-3 shadow hide toast position-absolute align-items-center top-0 end-0" id="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="p-3 d-flex align-items-center justify-content-between bg-warning text-dark">
                <p class="mb-0">Neka polja mogu biti već popunjena, to su informacije o vama od ranije.</p>
                <button type="button" class="btn-light btn-close" id="dismiss" aria-label="Close"></button>
            </div>
        </div>


        <form action="" method="">

        </form>


        <div class="row w-100 d-flex justify-content-center m-0">
            <div class="col-12 col-lg-6 col-md-8 col-sm-10">
                <div class="bg-dark text-light">

                    <form action="<?php $edit->infoAdd(); ?>" method="post">
                        <div class="mb-3">
                            <label class="form-label">Ime</label>
                            <input type="text" name="name" value="<?php echo $data['name'] ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prezime</label>
                            <input type="text" name="surname" value="<?php echo $data['surname'] ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Br. Tel</label>
                            <input type="text" name="tel" value="<?php echo $data['tel'] ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Biografija</label>
                            <textarea class="form-control" rows="3" name="biog"><?php echo $data['bio'] ?></textarea>
                        </div>
                        <button type="submit" name="info" class="btn btn-primary">Sačuvaj</button>
                    </form>

                </div>
            </div>
        </div>

        <!--  -->
        <hr class="text-light my-5">
        <!--  -->

        <div class="row w-100 d-flex justify-content-center m-0">
            <div class="col-12 col-lg-6 col-md-8 col-sm-10">
                <div class="bg-dark text-light">
                    <p class="text-light fs-5">Dodaj/zamjeni sliku profila</p>
                    <form action="<?php $addpic ?>" method="post" enctype="multipart/form-data">
                        <div class="input-group mb-3">
                            <input type="file" name="pic" class="form-control">
                            <label class="input-group-text">Upload</label>
                        </div>
                        <button type="submit" name="img" class="btn btn-primary">Sačuvaj</button>
                    </form>
                </div>
            </div>
        </div>


        <!-- // -->
        <hr class="text-light my-5">
        <!-- // -->

        <div class="row w-100 d-flex justify-content-center m-0">
            <div class="col-12 col-lg-6 col-md-8 col-sm-10">
                <div class="bg-dark text-light">
                    <form action="<?php $rules ?>" method="post">
                        <label class="form-label">Komunikativnost u autu (odaberi)</label>
                        <select class="form-select mb-3
                        " aria-label="Default select example" name="rule1">
                            <option selected value="<?php echo $getrules['rule1'] ?>"><?php echo $getrules['rule1'] ?></option>
                            <option value="Ne volim pričati">Ne volim pričati</option>
                            <option value="Volim pričati">Volim pričati</option>
                        </select>
                        <label class="form-label">Muzika u autu (odaberi)</label>
                        <select class="form-select mb-3
                        " aria-label="Default select example" name="rule2">
                            <option selected value="<?php echo $getrules['rule2'] ?>"><?php echo $getrules['rule2'] ?></option>
                            <option value="Ne slušam muziku">Ne slušam muziku</option>
                            <option value="Muziku slušam pomalo">Slušam pomalo</option>
                            <option value="Slušam sve">Slušam sve</option>
                        </select>
                        <label class="form-label">Pušenje u autu (odaberi)</label>
                        <select class="form-select mb-3
                        " aria-label="Default select example" name="rule3">
                            <option selected value="<?php echo $getrules['rule3'] ?>"><?php echo $getrules['rule3'] ?></option>
                            <option value="U autu se ne puši">U autu se ne puši</option>
                            <option value="U autu se puši">U autu se puši</option>
                            <option value="Stajanje je uredu">Stajanje je uredu</option>
                        </select>
                        <button type="submit" name="rules" class="btn btn-primary">Sačuvaj</button>
                    </form>
                </div>
            </div>
        </div>

        <!--  -->
        <hr class="text-light my-5">
        <!--  -->

        <div class="row w-100 d-flex justify-content-center m-0">
            <div class="col-12 col-lg-6 col-md-8 col-sm-10">
                <div class="bg-dark text-light">
                    <form action="<?php $car ?>" method="post">
                        <div class="mb-3">
                            <label class="form-label">Naziv</label>
                            <input type="text" name="carname" class="form-control" value="<?php echo $carname['carname'] ?>" placeholder="npr. BMW">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Model</label>
                            <input name="model" type="text" class="form-control" value="<?php echo $carname['model'] ?>" placeholder="npr. E92">
                        </div>
                        <button type="submit" name="car" class="btn btn-primary">Sačuvaj</button>
                    </form>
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
    exit();
}
?>