<?php include('./page-parts/header.php') ?>



<nav class="bg-dark">
    <div class="container w-100 h-100 text-light d-flex justify-content-between align-items-center">
        <div class="">
            <h4>Trebaš prijevoz?</h4>
        </div>
        <div class="w-25 d-flex justify-content-between options">
            <a class="fs-5 text-decoration-none  text-light" href="#">Traži</a>
            <a class="fs-5 text-decoration-none  text-light" href="#">Ponudi</a>
            <a class="fs-5 text-decoration-none  text-light" href="#">Logiraj se</a>
        </div>
    </div>
</nav>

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

            <button type="submit" class="btn btn-primary position-relative w-100">Traži</button>
        </form>
    </div>

</section>

<footer class="bg-dark d-flex justify-content-center align-items-end">
<p class="text-light">Made by ASLAN PTS</p>
</footer>


















<?php include('./page-parts/footer.php') ?>