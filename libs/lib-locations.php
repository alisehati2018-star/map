<?php

$Save_the_number_location = 5000; // تعداد لوکیشن های ذخیره شده در دیتابیس مربوط به هر شناسه


##################

// پیدا کردن آخرین لوکیشن و نمایش در نقشه
function findLocation($param) {
    global $pdo;

    if (isset($param)) {

        // $sql = "SELECT * FROM `locations` WHERE id_user like '%{$param["send"]}%' ORDER BY `id` DESC LIMIT 1 ";
        $sql = "SELECT * FROM (SELECT * FROM `locations` WHERE id_user=:idUser ORDER BY `id` DESC LIMIT 2 ) sub
        ORDER BY `id` ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':idUser' => $param]);
        if ($stmt->rowCount()) {

            $result = $stmt->fetchAll(PDO::FETCH_OBJ);
            return json_encode($result);
        } else {

            return false;
        }
    }
}
function getAllLocationUser($param) {
    global $pdo;

    if (isset($param)) {

        // $sql = "SELECT * FROM `locations` WHERE id_user like '%{$param["send"]}%' ORDER BY `id` DESC LIMIT 1 ";
        $sql = "SELECT * FROM `locations` WHERE id_user=:idUser";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':idUser' => $param]);
        if ($stmt->rowCount()) {

            $result = $stmt->fetchAll(PDO::FETCH_OBJ);
            // var_dump($result);
            return json_encode($result);
        } else {

            return false;
        }
    }
}








// ذخیره لوکیشن ارسال شده از فرستنده
//getGPS
function getGps($id_user, $lat, $lng, $speed) {
    global $pdo;

    if (isset($id_user) and isset($lat) and isset($lng) and isset($speed)) {
        $sql = "INSERT INTO `locations` (`id_user`, `lat`, `lng`, `speed`) VALUES ( :id_user, :lat, :lng, :speed);";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([':id_user' => $id_user, ':lat' => $lat, ':lng' => $lng, ':speed' => $speed]);
        if ($stmt->rowCount()) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}


function check_verified_user($id_user) {
    global $pdo;

    $sql = "SELECT * FROM `users` WHERE id_user=:id_user ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $id_user]);
    if ($stmt->rowCount()) {

        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        foreach ($result as $verified_user) {
            $result_verifiedUser = $verified_user->verified;
            $result_verifiedUser = $verified_user->verified;
        }
        // echo ($result_verifiedUser);
        return $result_verifiedUser;
    }
}


// حذف دیتای مشخص از دیتابیس(فیلتر کردن و ذخیره مقدار دلخواه دیتا در دیتابیس)
function removeAdditionalData($id_user) {
    global $pdo;
    global $Save_the_number_location;

    $sql = "SELECT * FROM `locations` WHERE id_user=$id_user ORDER BY `id` DESC ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount()) {

        $result = $stmt->fetchAll(PDO::FETCH_OBJ);

        $sizeArray = sizeof($result);
        if ($sizeArray > $Save_the_number_location) {
            $count = 0;
            $extra_ids = '';
            foreach ($result as $id) {
                if ($count > $Save_the_number_location) {
                    $extra_ids .= $id->id . ',';
                }
                $count++;
            }
            $extra_ids = substr($extra_ids, 0, -1);
            $sql = "DELETE FROM `locations` WHERE id IN ($extra_ids) ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }
    }
}



// فیلتر کردن دیتا براساس تاریخ
function history($dataUser, $dataHistory) {

    // var_dump($dataUser);die;
    global $pdo;
    if (isset($dataUser)) {

        $array = explode('/', $dataHistory);
        $year = $array[0];
        $month = $array[1];
        $day = $array[2];
        $result_date = jalali_to_gregorian($year, $month, $day, '-');

        //get today date using now() function
        // if ($dataHistory == 0) {

        //     return false;
        // }
        // if ($dataHistory == 1) {
        // $sql = "SELECT * FROM `locations` WHERE  id_user like '%{$dataUser}%' AND DATE created_at=" .$result_date;
        $sql = "SELECT * FROM `locations` WHERE  id_user like '%{$dataUser}%' AND  created_at BETWEEN  ('" . $result_date . " 00:00:00') AND ('" . $result_date . " 23:59:59')";
        // var_dump($sql);die;
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        return json_encode($result);
        // }
        // elseif ($dataHistory == "یک هفته اخیر") {
        //     $sql = "SELECT * FROM `locations` WHERE  id_user like '%{$dataUser}%' AND  created_at > date_sub(now(), interval 1 week) ;";
        //     $stmt = $pdo->prepare($sql);
        //     $stmt->execute();
        //     $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        //     return json_encode($result);
        // }
        // elseif ($dataHistory == "یک ماه اخیر") {
        //     $sql = "SELECT * FROM `locations` WHERE  id_user like '%{$dataUser}%' AND  created_at > date_sub(now(), interval 5 week);";
        //     $stmt = $pdo->prepare($sql);
        //     $stmt->execute();
        //     $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        //     return json_encode($result);
        // }

    }
}



// تمام لوکیشن های کابر
function findAllLocationInfo($param) {
    global $pdo;


    $sql = "SELECT * FROM `locations` WHERE id_user='" . $param . "' ORDER BY `id` DESC ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount()) {

        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        return json_encode($result);
    } else {

        return false;
    }
}
//حذف تمام لوکیشن کاربر
function deleteAllLocationInfo($param) {
    global $pdo;


    $sql = "DELETE FROM `locations` WHERE id_user='" . $param . "'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

// دریافت اطلاعات بر اساس سرعت در بازه زمانی تعیین شده
function get_reportingSpeed($data) {
    $date_start = jtg($data['date_start']);
    $date_end = jtg($data['date_end']);
    $speed = $data['speed_check'];
    $idUser = $data['idUser'];

    global $pdo;

    if (!empty($date_start) && !empty($date_end) && !empty($speed) && !empty($idUser) && $speed != '0') {

        $sql = "SELECT * FROM `locations` WHERE `created_at` BETWEEN '" . $date_start . " 00:00:00' AND '" . $date_end . " 23:59:00' AND id_user='" . $idUser . "' AND speed >='" . $speed . "' ";
        // var_dump($sql);die;
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        if ($stmt->rowCount()) {

            $result = $stmt->fetchAll(PDO::FETCH_OBJ);
            return $result;
        } else {

            return false;
        }
    } else {
        return false;
    }
}

function jtg($data) {
    $array = explode('/', $data);
    $year = $array[0];
    $month = $array[1];
    $day = $array[2];
    $result_date = jalali_to_gregorian($year, $month, $day, '-');
    return $result_date;
}

function get_info_limit_area($id) {
    global $pdo;
    $result_info = array();
    $sql = "SELECT * FROM `limitarea` WHERE id_user='" . $id . "'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount()) {
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $result_info = array(
            'status_limit_area' => $result['status_limit_area'],
            'flag_inside_outside' => $result['flag_inside_outside']
        );
    } else {
        $result_info = array(
            'status_limit_area' => 0,
            'flag_inside_outside' => 0
        );
    }

    return $result_info;
}
