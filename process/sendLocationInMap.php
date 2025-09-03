<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

//فرستادن لوکیشن روی نقشه 
$input = $_POST['send'];
$find = findLocation($input);

if($find != false){
    echo json_encode($find);
}

