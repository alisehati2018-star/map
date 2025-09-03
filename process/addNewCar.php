<?php

include '../bootstrap/init.php';

// check isAjaxRequest or not
if (!isAjaxRequest()) {

    diepage("Invalid Request!");

}


//  دریافت اطلاعات افزودن خودرو و چک کردن آنها
if (!empty($_POST["id_user"]) and !empty($_POST["phoneNumber"]) and !empty($_POST["carType"]) and !empty($_POST["carPlate"]) ) {

    $id_user = $_POST['id_user'];

    if (!preg_match('/^(09)\d{9}$/', $id_user)) {

        echo '<p class="error">شناسه دستگاه به درستی وارد نشده است .</p>';
    }
    elseif (checkId($id_user)) {

        echo '<p class="error">شناسه دستگاه قبلا استفاده شده است .</p>';
    }
    else{
        if (addNewCar($_POST)) {

            echo '<p class="success">مکان با موفقیت در پایگاه داده ثبت شد.</p>';
        } else {

            echo '<p class="error">مشکلی در ثبت مکان بوجود آمده است.</p>';
        }
    }

}else{

    echo '<p class="error">تمام فیلد ها را پر کنید</p>';

}

