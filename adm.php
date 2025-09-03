<?php

include "bootstrap/init.php";

if (isset($_GET['logout']) and $_GET['logout'] == 1) {
    logoutAdm();
}


// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     if (!loginAdm($_POST['username'], $_POST['password'])) {
//         message('نام کاربری یا پسوورد اشتباه است', 'error');
//     }
// }

if (isLoggedinadm()) {
    $params = $_GET ?? [];
    $userInfo = getInformationUsers($params);
    // dd($locations);
    include "tpl/tpl-adm.php";
} else {
    include "tpl/tpl-adm-login.php";
}