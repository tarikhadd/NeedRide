<?php

session_start();

if (isset($_SESSION['name']))
{
    session_destroy();
    header('location:login.php');
    exit();
}

if (!isset($_SESSION['name']))
{
    header('location:login.php');
    exit();
}