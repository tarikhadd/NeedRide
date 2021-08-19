<?php

include('../vendor/autoload.php');

use Tarik\Transports;

$addride = new Transports();
$add = $addride->addTransport();

?>

<?php
 if(isset($_SESSION["name"])):
?>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-dark" id="exampleModalLabel">Dodaj prijevoz ( molimo popunite sva polja )</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form id="add-ride" class="text-dark ride" action="<?php $add ?>" method="POST">

                <div class="form-floating">
                    <input type="text" class="form-control shadow-lg mb-0" id="from" name="from">
                    <label >Od kud idete</label>
                    <div  class="form-text mb-3 text-dark">Iz kojeg mjesta nudite prijevoz</div>
                </div>
                <div class="form-floating">
                    <input type="text" class="form-control shadow-lg mb-0" id="to" name="to">
                    <label >Do kojeg mjesta</label>
                    <div  class="form-text mb-3 text-dark">U kojem mjestu je vaše odredište</div>
                </div>
                <div class="form-floating mb-3">
                    <input type="date" class="form-control shadow" id="date" name="date">
                    <label>Datum</label>
                    <div  class="form-text mb-3 text-dark">Datum kad putujete</div>
                </div>
                <div class="form-floating">
                    <input type="time" class="form-control shadow-lg mb-0" id="time" name="time">
                    <label >U koliko sati</label>
                    <div  class="form-text mb-3 bg-warning p-1  text-dark mb-3">Vazno! AM je za jutarnje vrijeme dok je PM za poslijepodnevno</div>
                </div>
                <div class="form-floating">
                    <input type="number" class="form-control shadow-lg mb-3" name="seats" id="seats">
                    <label>Koliko imate slobodnih mjesta</label>
                </div>
                <button type="submit" name="addride" class="btn btn-primary position-relative w-100 mb-3">Objavi prijevoz</button>

            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div> -->
        </div>
    </div>
</div>

<script src="../resources/JS/add-transport.js"></script>

<?php
endif;

if(!isset($_SESSION["name"]))
{
exit();
}
?>