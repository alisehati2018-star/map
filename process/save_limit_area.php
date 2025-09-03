<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

$data = set_limit_area($_POST['shape_result'],$_POST['id_user'],$_POST['status']);

if ($data) {
    echo json_encode('ok');
} else {
    echo json_encode('error');
}
