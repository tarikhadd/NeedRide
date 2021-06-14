<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../resources/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../resources/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Document</title>
</head>

<body>

    <nav class="bg-dark">
        <div class="container w-100 h-100 text-light d-flex justify-content-between align-items-center">
            <div class="">
                <a href="needride.php" class="text-decoration-none text-light"><h4 class="m-0">Trebaš prijevoz?</h4></a>
            </div>
            <div class="w-25  justify-content-between options">
                <a class="fs-5 text-decoration-none d-none  text-light" href="transports.php">Traži</a>
                <a class="fs-5 text-decoration-none  d-none text-light" href="#">Ponudi</a>

                <div class="dropdown">
                    <a class="fs-5 text-decoration-none  text-light" href="profile.php" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                        <i style="transform:scale(1.1)" class="fas fa-user"></i>
                        <i class="fas fa-angle-down"></i>
                    </a>

                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                        <li class="p-2"><a class="dropdown-item px-4 mb-2" href="transports.php">
                                <i class="fas fa-car"></i>
                                Tvoji prijevozi</a>
                        </li>
                        <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="user-info.php">
                                <i class="far fa-user-circle"></i>
                                Tvoje informacije</a>
                        </li>
                        <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="inbox.php">
                                <i class="far fa-envelope"></i>
                                Poruke</a>
                        </li>
                        <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="user.php">
                        <i class="fas fa-key"></i>
                                Zamjeni lozinku</a>
                        </li>
                        <li class="p-2 pt-0"><a class="dropdown-item px-4 mb-2" href="user.php">
                                <i class="fas fa-sign-out-alt"></i>
                                Odjavi se</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>