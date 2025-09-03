<?php

include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {
    diepage("Invalid Request!");
}

// حذف اطلاعات خودرو
$inputiduser = $_POST['iduser'];
$deleteResult = deleteInformationsCar(['iduser' => $inputiduser]);

    if (isset($deleteResult)) {
        echo '<p class="success">اطلاعات با موفقیت حذف شد </p>';
    } else {
        echo '<p class="error">مشکلی در حذف اطلاعات بوجود آمده است.</p>';
    }
