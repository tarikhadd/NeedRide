<?php

session_start();

include('../vendor/autoload.php');

?>

<?php
 if(isset($_SESSION["name"])):
?>


<?php include('./page-parts/header.php') ?>

<section class="inbox bg-dark pt-5 d-flex justify-content-center align-items-center">
    <div class="container inbox-card mx-4 bg-dark">
        <div class="row d-flex justify-content-center">
            <div class="col-12">
                <ol class="list-group list-group-numbered">
                    
                    <?php for($i=0;$i<15;$i++): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-start p-3">
                        <a href="/needride" class="d-flex text-decoration-none justify-content-between w-100 text-dark">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold">Karolina Herrera</div>
                        </div>
                        </a>
                        <span class="badge bg-success rounded-pill">1</span>
                    </li>
                    <?php endfor; ?>
                </ol>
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
}
?>