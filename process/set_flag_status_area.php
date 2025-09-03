<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

$data = set_flag_status_area($_POST['status_area'],$_POST['id_user']);