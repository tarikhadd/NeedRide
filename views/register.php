<?php

include('../vendor/autoload.php');

$register = new \Tarik\Register();


?>


<?php include('./page-parts/header.php') ?>

<section class="transports d-flex justify-content-center align-items-center">

        <div class="card p-4 mx-2 login" style="height: fit-content;">
            <h4 class="text-center w-100 mb-4">Log in</h4>
            <form class="" action="<?php $register->register(); ?>" method="POST" id="register">
                 <div class="form-floating">
                    <input type="text" class="form-control shadow-lg" name="name" id="name" placeholder="Vaše ime">
                    <label>Ime</label>
                    <p class="text-danger mb-3" id="errorname"></p>
                </div>
                <div class="form-floating">
                    <input type="text" class="form-control shadow-lg" id="surname" name="surname" placeholder="pVaše prezime">
                    <label>Prezime</label>
                    <p class="text-danger mb-3" id="errorsurname"></p>
                </div>
                <div class="form-floating">
                    <input type="text" class="form-control shadow-lg" id="city" name="city" placeholder="Iz kojeg ste grada">
                    <label >Grad (gdje živite)</label>
                    <p class="text-danger mb-3" id="cityerror"></p>
                </div>
                <div class="form-floating">
                    <input type="number" class="form-control shadow-lg" id="age" min="18" value="18" name="years" placeholder="Koliko imate godina">
                    <label >Vaše godine</label>
                    <p class="text-danger mb-3" id=" errorage"></p>
                </div>
                <div class="form-floating">
                    <input type="email" class="form-control shadow" id="email" name="email" placeholder="primjer@primjer.com">
                    <label for="floatingInput">Email</label>
                    <p class="text-danger mb-3" id="emailerror"></p>
                </div>
                <div class="form-floating">
                    <input type="password" class="form-control shadow-lg " id="pass" name="password" placeholder="password">
                    <label >Password</label>
                    <p class="text-danger mb-3" id="passerror"></p>
                </div>
                <button type="submit" name="register" class="btn btn-primary position-relative w-100 mb-3">Registriraj se</button>

                <a href="login.php" class="text-dark text-decoration-none ">Već ste registrovani? Prijavite se</a>
            </form>
        </div>

        <script src="../resources/JS/register.js"></script>


    </section>




<?php include('./page-parts/footer.php') ?>