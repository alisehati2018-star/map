<?php
include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}


// فرستادن اطلاعات فیلتر کردن بر اساس تاریخ  بر روی سایت
$input = $_POST['send_id'];
$input_history = $_POST['send_history'];

$data = history($input, $input_history);

if (isset($data)) {
    echo json_encode($data);
} else {
    echo "یافت نشد!";
}

