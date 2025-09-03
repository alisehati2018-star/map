<?php


function isLoggedin()
{
    return isset($_SESSION['login']);
}


function logout()
{
    unset($_SESSION['login']);
}

// تنظیم کردن کوکی به مدت 15 روز
setcookie("logged", 'login', time() + (86400 * 15));

if (!isset($_COOKIE['logged'])) {

    logout();
    unset($_COOKIE['logged']);
    session_destroy();
} else {
    isLoggedin();
}

// ذخیره اطلاعات ثبت نام کننده در دیتابیس
function registerUser($data)
{
    $password = $data['pass'];
    $cartype_carplate = $data['carPlate'] . ' ( ' . $data['carType'] . ' ) ';
    $hash_pass = encrypt_decrypt($password, 'encrypt');
    global $pdo;

    $sql = "INSERT INTO `users` (`name_family`, `id_user`, `phoneNumber`, `carPlate`, `pass`) VALUES (:name_family, :id_user, :phoneNumber, :carPlate, :pass);";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name_family' => $data['name_family'], ':id_user' => $data['id_user'], ':phoneNumber' => $data['phoneNumber'], ':carPlate' => $cartype_carplate, ':pass' => $hash_pass]);
    if ($stmt->rowCount()) {

        return true;
    } else {

        return false;
    }
}

// ذخیره کردن خودرو در دیتابیس
function addNewCar($data)
{

    $password = $data['pass'];
    $hash_pass = encrypt_decrypt($password, 'encrypt');
    $cartype_carplate = $data['carPlate'] . ' ( ' . $data['carType'] . ' ) ';

    global $pdo;

    $sql = "INSERT INTO `users` (`name_family`, `id_user`, `phoneNumber`, `carPlate`, `pass`) VALUES ( :name_family, :id_user, :phoneNumber, :carPlate, :pass);";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name_family' => $data['name_family'], ':id_user' => $data['id_user'], ':phoneNumber' => $data['phoneNumber'], ':carPlate' => $cartype_carplate, ':pass' => $hash_pass]);
    if ($stmt->rowCount()) {

        return true;
    } else {

        return false;
    }
}


// چک کردن کاربر برای ورود
function logIn($data)
{
    global $pdo;
    $password = $data['pass'];
    $hash_pass = encrypt_decrypt($password, 'encrypt');
    // $password   = $_POST['pass'];
    // $hashed_password = md5($password);
    if (isset($_POST["loginbtn"])) {
        $sql = "SELECT * FROM `users` WHERE `phoneNumber`=:phoneNumber and `pass`=:pass";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':phoneNumber' => $data['phoneNumber'], ':pass' => $hash_pass]);
        if ($stmt->rowCount()) {

            $_SESSION['login'] = 1;
            return true;
        }
    }
}


// دریافت اطلاعات کاربر از دیتابیس با استفاده از شماره تلفن
function UserInformation($data)
{
    global $pdo;
    if (isLoggedin()) {
        $sql = "SELECT * FROM `users` WHERE phoneNumber =" . $data;
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        if ($stmt->rowCount()) {
            $result = $stmt->fetchAll(PDO::FETCH_OBJ);
            // var_dump($result);
            foreach ($result as $status) {
              $extra_ids = $status->payment_day;
               // $extra_verify = $status->verified;
               // var_dump($extra_verify);die;
                // $extra_payment_day = $status->payment_day;
              if ($extra_ids == 0) {
                  $sql = "UPDATE `users` SET verified =0 WHERE `payment_day`= 0 AND verified != 2  " ;
                  $stmt = $pdo->prepare($sql);
                  $stmt->execute();
              }
                // else{
                //     $sql = "UPDATE `users` SET verified =1 WHERE `payment_day`> 0 " ;
                //     $stmt = $pdo->prepare($sql);
                //     $stmt->execute();
                // }

                // echo($extra_ids);

            }

            // die();
            // echo($extra_ids);
            // if($extra_ids == "0"){
            //     // echo "ok";
            //     header("location:".BASE_URL."?statusError=5050");
            //     logout();
            //     exit;
            // }

            // var_dump($result);die;
            return $result;
            // $extra_ids = '';
        } else {
            logout();
        }
    } else {
        return false;
    }
}


// دریافت شناسه کاربر از دیتابیس
function findUserId($param = [])
{
    global $pdo;
    if (isset($param["send"])) {
        $sql = 'SELECT * FROM `users` WHERE carPlate = "' . $param["send"] . '" ';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        if ($result = $stmt->fetch(PDO::FETCH_OBJ)) {
            return json_encode($result);
        }
    }
}


// ویرایش اطلاعات خودرو
function editInformationsCar()
{

    global $pdo;
    $sql = 'UPDATE `users` SET `id_user`=:id_useredit,  `carPlate`=:carPlateedit, `phoneNumber`=:phoneNumberedit  WHERE `id`= :idedit ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_useredit' => $_POST['id_useredit'], ':carPlateedit' => $_POST['carPlateedit'], ':phoneNumberedit' => $_POST['phoneNumberedit'], ':idedit' => $_POST['idedit']]);
    if ($stmt->rowCount()) {
        return $stmt;
    } else {
        return false;
    }
}

//ویرایش اطلاعات کاربر
function editInfoUser()
{
  $password = $_POST['passUser'];
  $hash_pass = encrypt_decrypt($password, 'encrypt');

    global $pdo;
    $sql = 'UPDATE `users` SET `name_family`=:name_family, `pass`=:pass  WHERE `phoneNumber`= :phoneNumber ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name_family' => $_POST['nameUser'], ':phoneNumber' => $_POST['phoneNumberedit'], ':pass' => $hash_pass ]);
    if ($stmt->rowCount()) {
        return $stmt;
    } else {
        return false;
    }
}


// حذف اطلاعات خودرو
function deleteInformationsCar($data = [])

{
    global $pdo;
    if (isset($data["iduser"])) {
        $sql = 'DELETE FROM `users` WHERE `id_user` = "' . $data["iduser"] . '"';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        if ($stmt->rowCount()) {
            return $stmt;
        } else {
            return false;
        }
    }
}


// چک کردن شناسه کاربر
function checkId($id_user)
{
    global $pdo;
    $sql = "SELECT * FROM `users` WHERE `id_user`=:id_user ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $id_user]);
    if ($stmt->rowCount()) {
        return true;
    }
}


// تابع رمزنگاری
function encrypt_decrypt($string, $action = 'encrypt')
{
    $encrypt_method = "aes-256-cfb8";
    $secret_key = 'AA74CDCC2BBRT935136HH7B63C27'; // user define private key
    $secret_iv = '5fgf5HJ5g27'; // user define secret key
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 16); // sha256 is hash_hmac_algo
    if ($action == 'encrypt') {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } else if ($action == 'decrypt') {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }
    return $output;
}



// // دریافت اطلاعات کاربر از دیتابیس با استفاده از شماره تلفن
// function chechStatus()
// {
//     global $pdo;
//     // if (isLoggedin()) {
//         $sql = "SELECT * FROM `users`";
//         $stmt = $pdo->prepare($sql);
//         $stmt->execute();
//         if ($stmt->rowCount()) {
//             $result=$stmt->fetchAll(PDO::FETCH_OBJ);
//             foreach($result as $status){
//                 $extra_ids = $status->verified;
//             }
//             var_dump($result);
//             echo($extra_ids);
//             if($extra_ids = '0'){
//                 echo "ok";
//                 logout();
//                 header("location:".BASE_URL."?statusError=5050");
//                 exit;
//             }
//             // return $result;
//             // $extra_ids = '';
//         }
//         // else{
//         //     logout();
//         // }

//     // } else {
//     //     return false;
//     // }

// }

// آپدیت اطلاعات کاربر پس از پرداخت اشتراک
function update_verified_paymentDay($id_user, $paymentDay)
{
    global $pdo;

    $sql = "UPDATE `users` SET `verified`=:verified,  `payment_day` = payment_day + :payment_day  WHERE `id_user` IN ($id_user) ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':verified' => 1, ':payment_day' => $paymentDay]);
    if ($stmt->rowCount()) {
        return $stmt;
    } else {
        return false;
    }
}

// آپدیت قیمت پس از پرداخت اشتراک
function update_paid($id_user,$payment)
{
    global $pdo;

    // var_dump($payment);die;
    $sql = "UPDATE `users` SET `paid`= paid + :payment  WHERE `id_user`= " . $id_user ;
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':payment' => $payment]);
    if ($stmt->rowCount()) {
        return $stmt;
    } else {
        return false;
    }
}

function set_limit_area($shape_result,$id_user,$status){
    //check if user has limit area
    global $pdo;
    $sql="SELECT * FROM `limitarea` WHERE `id_user`=:id_user";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $id_user]);
    // $result = $stmt->fetch(PDO::FETCH_OBJ);
    if ($stmt->rowCount()) {
        //update limit area
        $sql = "UPDATE `limitarea` SET `geometry`=:geometryP, `status_limit_area`=:status_limit_area WHERE `id_user`=:id_user";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':geometryP' => json_encode($shape_result['geometry']), ':status_limit_area' => $status, ':id_user' => $id_user]);
        if ($stmt->rowCount()) {
            return $stmt;
        } else {
            return false;
        }
        
    }else{
        //insert limit area
        $sql="INSERT INTO `limitarea`(`id_user`, `type`, `geometry`,`status_limit_area`) VALUES (:id_user,:typeP, :geometryP,:status_limit_area)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_user' => $id_user, ':typeP' => $shape_result['type'], ':geometryP' => json_encode($shape_result['geometry']),':status_limit_area' => $status]);
    
        if ($stmt->rowCount()) {
            return true;
        } else {
            return false;
        }
    }
}

function set_flag_inside_outside($flag_inside_outside,$id_user){
    //update flag_inside_outside in table limitarea where id_user
    global $pdo;
    $sql = "UPDATE `limitarea` SET `flag_inside_outside`=:flag_inside_outside WHERE `id_user`=:id_user";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':flag_inside_outside' => $flag_inside_outside, ':id_user' => $id_user]);
    return true;

}

function set_flag_status_area($flag_status_area,$id_user){
    //update flag_inside_outside in table limitarea where id_user
    global $pdo;
    $sql = "UPDATE `limitarea` SET `status_limit_area`=:flag_status_area WHERE `id_user`=:id_user";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':flag_status_area' => $flag_status_area, ':id_user' => $id_user]);
    return true;

}
function get_limit_area($id_user){
    
    global $pdo;
    $sql="SELECT * FROM `limitarea` WHERE `id_user`=:id_user";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $id_user]);
    if ($result = $stmt->fetchAll(PDO::FETCH_OBJ)) {
        return $result;
    }
}


function remove_limit_area($data,$id_user){
    $limitarea_id = $data["properties"]["id"];
    
    global $pdo;
    $sql="DELETE FROM `limitarea` WHERE `id_user`=:id_user AND limitarea_id=:limitarea_id" ;
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $id_user , ':limitarea_id' => $limitarea_id]);
    if ($stmt->rowCount()) {
        return true;
    } else {
        return false;
    }
}

function edit_limit_area($data,$id_user){
    $limitarea_id = $data["properties"]["id"];
    // $limit_area_message = $message;
    global $pdo;
    $sql="UPDATE `limitarea` SET `geometry`=:geometryP WHERE `id_user`=:id_user AND limitarea_id=:limitarea_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $id_user ,':geometryP' => json_encode($data['geometry']), ':limitarea_id' => $limitarea_id]);
    if ($stmt->rowCount()) {
        return true;
    } else {
        return false;
    }
}

function get_message_limit_area($id_user){
    
    global $pdo;
    $sql="SELECT * FROM `limitarea` WHERE `id_user`=:id_user";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $id_user]);
    if ($result = $stmt->fetch(PDO::FETCH_OBJ)) {
        return $result;
    }
}
