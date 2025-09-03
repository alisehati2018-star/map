<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

$data = get_message_limit_area($_POST['id_user']);
if ($data) {
    echo json_encode($data);
} else {
    echo json_encode('error');
}