<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}


$input = $_POST['idUser'];
$find = findAllLocationInfo($input);
echo $find;
// if($find !== false){
//     echo json_encode($find);
// }
