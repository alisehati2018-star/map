<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

$data = remove_limit_area($_POST['geojson_remove'],$_POST['id_user']);
if ($data) {
    echo json_encode('ok');
} else {
    echo json_encode('error');
}