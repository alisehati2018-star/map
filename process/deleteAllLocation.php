<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}


$input = $_POST['idUser'];
deleteAllLocationInfo($input);
