<?php





include '../bootstrap/init.php';


// ثبت نام کاربر در سایت
if (!empty($_POST["id_user"]) and !empty($_POST["phoneNumber"]) and !empty($_POST["carPlate"]) and !empty($_POST["pass"]) and !empty($_POST["name_family"])) {

    $id_user = trim($_POST['id_user']);
    $phoneNumber = trim($_POST['phoneNumber']);
    $carPlate = trim($_POST['carPlate']);
    $password = trim($_POST['pass']);

    if (!preg_match('/^(09)\d{9}$/', $phoneNumber)) {

        header("location:" . BASE_URL . "index.php?error=1020");
        exit;
    }
    elseif (!preg_match('/^[a-z0-9][a-z0-9]{6,20}$/i', $password)) {

        header("location:" . BASE_URL . "index.php?errorPass=2020");
        exit;
    }
    elseif (!preg_match('/^(09)\d{9}$/', $id_user)) {

        header("location:" . BASE_URL . "index.php?errorid=2040");
        exit;
    }
    elseif (checkId($id_user)) {

        header("location:" . BASE_URL . "index.php?errorid_user=2050");
        exit;
    }
    elseif (checkId($phoneNumber)) {

        header("location:" . BASE_URL . "index.php?error_phoneNumber=2060");
        exit;
    }
    else {

        if (registerUser($_POST)) {

            header("location:" . BASE_URL . "tpl/tpl-login.php");
            exit;
        } else {

            header("location:http:" . BASE_URL . "index.php?wrong=1030");
            exit;
        }
    }
} else {

    header("location:" . BASE_URL . "index.php?empty=1010");
    exit;
}
