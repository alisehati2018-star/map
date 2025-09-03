<?php


include '../bootstrap/init.php';

if(!isAjaxRequest()){
    diepage("Invalid Request!");
}



//request is Ajax and ok
if(is_null($_POST['id']) or !is_numeric($_POST['id'])){
    echo "Invalid User!";
    die();
}


echo toggleStatus($_POST['id'],$_POST['is_activate']);
