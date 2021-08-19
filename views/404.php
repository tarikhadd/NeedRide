<?php

session_start();

include('../vendor/autoload.php');

?>

<?php
 if(isset($_SESSION["name"])):
?>


<?php include('./page-parts/header.php') ?>

<div>
    <img class="img-fluid img-thumbnail" src="../files/images/no_transports/mini.jpg" alt="">
</div>
<div class="d-flex justify-content-center"><h4 class="fs-1 bg-warning m-2 p-2">Opcija je trenutno u izradi, uskoro će biti u funkciji!</h4></div>

<?php include('./page-parts/footer.php') ?>

<?php
endif;

if(!isset($_SESSION["name"]))
{
    header("location: needride.php");
}
?>