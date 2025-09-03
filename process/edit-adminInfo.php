<?php

include '../bootstrap/init.php';


// check isAjaxRequest or not
if (!isAjaxRequest()) {

    diepage("Invalid Request!");
}


// ویرایش اطلاعات خودرو
if (!empty($_POST["admin-name"]) and !empty($_POST["admin-password"])) {

    $username_A = $_POST['admin-name'];
    $password_A = $_POST['admin-password'];

    // if (!preg_match('/^(09)\d{9}$/', $id_user)) {

    //     echo '<p class="error">شناسه دستگاه به درستی وارد نشده است .</p>';
    // } 
    // else {

        if (edit_adminInfo($username_A,$password_A)) {

            echo '<p class="success">اطلاعات با موفقیت ویرایش شد </p>';
        } else {

            echo '<p class="error">مشکلی در ویرایش بوجود آمده است.</p>';
        }
    // }
} else {

    echo '<p class="error">تمام فیلد ها را پر کنید</p>';
}
