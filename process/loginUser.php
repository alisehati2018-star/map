<?php

include '../bootstrap/init.php';


$phone_number = $_POST['phoneNumber'];
$hashPhoneNumber =encrypt_decrypt($phone_number,'encrypt');

// ورود کاربر به سایت
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['phoneNumber']) || empty($_POST['pass'])) {

        header("location:". BASE_URL ."tpl/tpl-login.php?empty=2020");
        exit;

    }
    elseif (!logIn($_POST)) {

        header("location:". BASE_URL ."tpl/tpl-login.php?error=1020");
        exit;

    }else{
        header('location:'.BASE_URL.'?map='.$hashPhoneNumber);
        exit;

    }

}



    

