<?php

include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

// فرستادن شناسه کاربر روی سایت
$input = $_POST['send'];
$data = findUserId(['send' => $input]);
if($data !== false){

    echo json_encode($data);

}
