<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

// فرستادن اطلاعات  بر اساس سرعت  و فیلتر کردن بر اساس تاریخ  بر روی سایت
if (!empty($_POST['date_start']) && !empty($_POST['date_end']) && !empty($_POST['speed_check']) && !empty($_POST['idUser']) && $_POST['speed_check'] != '0') {
    $data = get_reportingSpeed($_POST);
    if (isset($data)) {
        echo json_encode($data);
    } else {
        echo json_encode('error');
    }
} else {
    echo json_encode('empty');
}
