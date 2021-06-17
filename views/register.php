<?php

include('../vendor/autoload.php');

$register = new \Tarik\Register();


?>


<?php include('./page-parts/header.php') ?>

<section class="transports d-flex justify-content-center align-items-center">

        <div class="card p-4 mx-2 login" style="height: fit-content;">
            <h4 class="text-center w-100 mb-4">Log in</h4>
            <form class="" action="<?php $register->register(); ?>" method="POST">
                 <div class="form-floating">
                    <input type="text" class="form-control shadow-lg mb-3" name="name" id="" placeholder="Vaše ime">
                    <label>Ime</label>
                </div>
                <div class="form-floating">
                    <input type="text" class="form-control shadow-lg mb-3" id="" name="surname" placeholder="pVaše prezime">
                    <label>Prezime</label>
                </div>
                <div class="form-floating">
                    <input type="text" class="form-control shadow-lg mb-3" id="" name="city" placeholder="Iz kojeg ste grada">
                    <label >Grad (gdje živite)</label>
                </div>
                <div class="form-floating">
                    <input type="number" class="form-control shadow-lg mb-3" id="" min="18" value="18" name="years" placeholder="Koliko imate godina">
                    <label >Vaše godine</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="email" class="form-control shadow" id="" name="email" placeholder="primjer@primjer.com">
                    <label for="floatingInput">Email</label>
                </div>
                <div class="form-floating">
                    <input type="password" class="form-control shadow-lg mb-3" id="" name="password" placeholder="password">
                    <label >Password</label>
                </div>
                <button type="submit" name="register" class="btn btn-primary position-relative w-100 mb-3">Registriraj se</button>

                <a href="login.php" class="text-dark text-decoration-none ">Već ste registrovani? Prijavite se</a>
            </form>
        </div>


    </section>




<?php include('./page-parts/footer.php') ?>