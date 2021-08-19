<?php


if(isset($_GET['status']))
{
    if ($_GET['status'] === 'fillallfileds')
    {
        echo "<div id='message' class='m-0 bg-danger'><h4 class='p-1 text-center text-light m-0'>Važno je da popunite sva polja kad objavljujete prijevoz.</h4></div>";
    }

    if  ($_GET['status'] === 'successfulyadded')
    {
        echo "<div id='message' class='m-0 bg-success'><h4 class='p-1 text-center text-light m-0'>Uspješno objavljen prijevoz.</h4></div>";
    }

    if ($_GET['status'] === 'uspjesno')
    {
        echo "<div id='message' class='m-0 bg-success'><h4 class='p-1 text-center text-light m-0'>Uspješno ste se registrovali.</h4></div>";
    }

}

if(isset($_GET['error']))
{
    
    if ($_GET['error'] === 'emailfalse')
    {
        echo "<div id='message' class='m-0 bg-danger'><h4 class='p-1 text-center text-light m-0'>Provjerite vaš email.</h4></div>";
    }
  

    if ($_GET['error'] === 'no')
    {
        echo "<div id='message' class='m-0 bg-danger'><h4 class='p-1 text-center text-light m-0'>Vaša lozinka nije tačna.</h4></div>";
    }

    if ($_GET['error'] === 'emailinuse')
    {
        echo "<div id='message' class='m-0 bg-danger'><h4 class='p-1 text-center text-light m-0'>Unešeni mail se koristi.</h4></div>";
    }
}