<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

$data = set_flag_inside_outside($_POST['flag_inside_outside'],$_POST['id_user']);