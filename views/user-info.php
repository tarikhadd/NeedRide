<?php include('./page-parts/header.php') ?>
<?php
require_once '../vendor/autoload.php';
// $test = new \Tarik\Test();
// $test->testt();
?>

<section class="user-info bg-dark d-flex justify-content-center">
    <div class="container row d-flex flex-column justify-content-center align-items-center">
        <div class="col-lg-6">
            <!-- Button trigger modal -->


            <div class="list-group user-info-link text-dark">
                <a href="#" class="list-group-item list-group-item-action mb-3" aria-current="true" 
                data-bs-toggle="modal" data-bs-target="#slikaProfila">
                    <i class="fas fa-plus-circle"></i>
                    Dodaj sliku profila
                </a>
                <a href="#" class="list-group-item list-group-item-action mb-3" aria-current="true" 
                data-bs-toggle="modal" data-bs-target="#info">
                    <i class="fas fa-plus-circle"></i>
                    Dodaj informacije o sebi
                </a>
                <a href="#" class="list-group-item list-group-item-action mb-3" aria-current="true"
                data-bs-toggle="modal" data-bs-target="#pravila">
                    <i class="fas fa-plus-circle"></i>
                    Uredi svoja pravila putovanja
                </a>
                <a href="#" class="list-group-item list-group-item-action mb-3" aria-current="true"
                data-bs-toggle="modal" data-bs-target="#vozilo">
                    <i class="fas fa-plus-circle"></i>
                    Dodaj naziv svog vozila
                </a>
            </div>




        </div>
    </div>


    <!-- Modal slika profila -->
    <div class="modal fade" id="slikaProfila" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark">
                    <h5 class="modal-title text-light" id="exampleModalLabel">Dodaj/zamjeni sliku profila</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-dark">
                    <form action="">
                        <div class="input-group mb-3">
                            <input type="file" class="form-control" id="inputGroupFile02">
                            <label class="input-group-text" for="inputGroupFile02">Upload</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Sačuvaj</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal informacije -->
    <div class="modal fade" id="info" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-light">
                    <h5 class="modal-title" id="exampleModalLabel">Dodaj/izmjeni informacije o sebi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-dark text-light">
                    <form action="">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Ime</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Prezime</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Br. Tel</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Biografija</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Sačuvaj</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pravila -->
    <div class="modal fade" id="pravila" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-light">
                    <h5 class="modal-title" id="exampleModalLabel">Dodaj/izmjeni pravila u autu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-dark text-light">
                    <form action="">
                        <select class="form-select mb-3
                        " aria-label="Default select example">
                            <option selected>Društvenost</option>
                            <option value="Ne volim pričati">Ne volim pričati</option>
                            <option value="Volim pričati">Volim pričati</option>
                        </select>
                        <select class="form-select mb-3
                        " aria-label="Default select example">
                            <option selected>Muzika u autu</option>
                            <option value="Ne slušam muziku">Ne slušam muziku</option>
                            <option value="Slušam pomalo">Slušam pomalo</option>
                            <option value="Slušam sve">Slušam sve</option>
                        </select>
                        <select class="form-select mb-3
                        " aria-label="Default select example">
                            <option selected>Pušenje u autu</option>
                            <option value="Ne slušam muziku">U autu se ne puši</option>
                            <option value="Slušam pomalo">U autu se puši</option>
                            <option value="Slušam sve">Stajanje je uredu</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Sačuvaj</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

       <!-- Modal vozilo -->
       <div class="modal fade" id="vozilo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-light">
                    <h5 class="modal-title" id="exampleModalLabel">Dodaj naziv i model vozila</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-dark text-light">
                <form action="">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Naziv</label>
                            <input type="text" class="form-control" placeholder="npr. BMW">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Model</label>
                            <input type="text" class="form-control" placeholder="npr. E92">
                        </div>
                        <button type="submit" class="btn btn-primary">Sačuvaj</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include('./page-parts/footer.php') ?>