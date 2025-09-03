<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

//فرستادن لوکیشن روی نقشه 
$input_location = $_POST['send_id'];
$find_location = getAllLocationUser($input_location);

if($find_location != false){
    echo json_encode($find_location);
}