<?php

include '../bootstrap/init.php';


// check isAjaxRequest or not
if (!isAjaxRequest()) {

    diepage("Invalid Request!");
}


// ویرایش اطلاعات خودرو
if (!empty($_POST["nameUser"]) and !empty($_POST["passUser"])) {

    $password = $_POST['passUser'];

    if (!preg_match('/^[a-z0-9][a-z0-9]{6,20}$/i', $password)) {

        echo '<p class="error"> کلمه عبور معتبر نمیباشد .</p>';
    }
    else {

        if (editInfoUser()) {

            echo '<p class="success">اطلاعات با موفقیت ویرایش شد </p>';
        } else {

            echo '<p class="error">مشکلی در ویرایش بوجود آمده است.</p>';
        }
    }
} else {

    echo '<p class="error">تمام فیلد ها را پر کنید</p>';
}
