<?php
include '../bootstrap/init.php';
// https://example.ir/process/getGPS.php?i=09112223344&t=35.3312&g=51.2812&s=85

if ($_GET) {
    $result = check_verified_user($_GET['i']);
    //  اروره 603 شارژ سیمکارت
    // دریافت اطلاعات از فرستنده

    if (!empty($_GET['i']) && $_GET['t'] > 0 && $_GET['g'] > 0 && $result != 0 && $result != NULL) {
        $limit_area = get_info_limit_area($_GET['i']);
        $limit_area_result = $limit_area['status_limit_area'] . $limit_area['flag_inside_outside'];

        if ($_GET['t'] != "0" && $_GET['g'] != "0") {
            getGps($_GET['i'], $_GET['t'], $_GET['g'], $_GET['s']);
            print_r("*" . $limit_area_result . "#");
            //echo "*10#";
        } else {
            echo "*NO# ";
        }
    } else {
        echo "*NO#";
    }
    removeAdditionalData($_GET['i']);
}

if ($_POST) {
    $result = check_verified_user($_POST['i']);
    if (!empty($_POST['i']) && $_POST['t'] > 0 && $_POST['g'] > 0 && $result != 0 && $result != NULL) {
        $limit_area = get_info_limit_area($_POST['i']);
        $limit_area_result = $limit_area['status_limit_area'] . $limit_area['flag_inside_outside'];
        if ($_POST['t'] != "0" && $_POST['g'] != "0") {
            getGps($_POST['i'], $_POST['t'], $_POST['g'], $_POST['s']);
            print_r("*" . $limit_area_result . "#");
            //echo "*10#";
        } else {
            echo "*NO# ";
        }
    } else {
        echo "*NO#";
    }
    removeAdditionalData($_POST['i']);
}
