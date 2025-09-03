<?php

function isLoggedinadm(){
    return isset($_SESSION['loginAdm']);
}

function getInformationUsers($params = []){
    global $pdo;
    // global $count;
    $condition = '';
    if(isset($params['verified']) and in_array($params['verified'],['0','1'])){
        $condition = "WHERE verified = {$params['verified']}";
    }
    // if (!isset($_GET['page'])) {
    //     $offset = $_GET['page'] = 0;
    // } else {
    //     $offset = ($_GET['page'] - 1) * 10;
    // }

    // $sql = "SELECT * FROM `users`";
    // $stmt = $pdo->prepare($sql);
    // $stmt->execute();
    // $count = $stmt->rowCount() / 4;



    // $sql ="SELECT * FROM `users` $condition ORDER BY `id` DESC LIMIT {$offset},10 ;";
    $sql ="SELECT * FROM `users` $condition ORDER BY `id` DESC ;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}


function loginAdm($data){

    global $pdo;
    if (isset($_POST["loginbtnAdm"])) {
        $sql = "SELECT * FROM `admin` WHERE `username`=:username and `password`=:pass";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $data['username'], ':pass' => $_POST['password'] ]);
        if ($stmt->rowCount()) {

            $_SESSION['loginAdm'] = 1;
            return true;
        }

    }else{
        return false;
    }
}

function logoutAdm(){
    unset($_SESSION['loginAdm']);
}

function toggleStatus($id,$isNotActive){
    global $pdo;
    $data = intval($isNotActive) ? 0 : 2 ;
    // var_dump($data);die;
    $sql ="UPDATE `users` SET verified = '".$data."' WHERE id = :id;";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id'=>$id]);
    return $stmt->rowCount();
}


function search_user($params = []){
    global $pdo;
    $sql ="SELECT * FROM `users` WHERE name_family like '%{$params["keyword"]}%' ;";
    // dd($sql);
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}

// ویرایش اطلاعات خودرو
function edit_adminInfo($adminName,$adminPass)
{

    global $pdo;
    $sql = 'UPDATE `admin` SET `username`=:username_admin,  `password`=:password_admin';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':username_admin' => $adminName, ':password_admin' => $adminPass]);
    if ($stmt->rowCount()) {
        return $stmt;
    } else {
        return false;
    }
}
function deleteUser_inAdmin($data)
{
    global $pdo;
    $sql = 'DELETE FROM `users` WHERE `id`=:id_user';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_user' => $data]);
    if ($stmt->rowCount()) {
        return $stmt;
    } else {
        return false;
    }
}
