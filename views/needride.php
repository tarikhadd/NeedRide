<?php include('./page-parts/header.php') ?>




<section class="main-section d-flex justify-content-center align-items-center">

    <div class="search">
        <form class="" action="">
            <div class="form-floating mb-3">
                <input type="text" class="form-control shadow" id="floatingInput" placeholder="Odakle idem">
                <label for="floatingInput">Odakle idem</label>
            </div>
            <div class="form-floating">
                <input type="text" class="form-control shadow-lg mb-3" id="where" placeholder="Gdje trebam">
                <label for="ehere">Gdje trebam</label>
            </div>
            <div class="form-floating">
                <input type="date" class="form-control shadow-lg mb-3" id="date" placeholder="date">
                <label for="date">Kad?</label>
            </div>

            <a href="transports.php" class="btn btn-primary position-relative w-100">Traži</a>
        </form>
    </div>

</section>









<?php include('./page-parts/footer.php') ?>