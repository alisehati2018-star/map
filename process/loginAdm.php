<?php

include '../bootstrap/init.php';


// $phone_number = $_POST['phoneNumber'];
// $hashPhoneNumber =encrypt_decrypt($phone_number,'encrypt');

// ورود کاربر به سایت
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        header('location:' . BASE_URL . 'adm.php?empty=2020');
        exit;

    } elseif (!loginAdm($_POST)) {

        header("location:" . BASE_URL . "adm.php?error=1020");
        exit;
    } else {

        header('location:' . BASE_URL . 'adm.php');
        exit;
    }
}
