<?php

include_once "bootstrap/init.php";

if (isset($_GET['logoutUser']) and $_GET['logoutUser'] == 1) {
    logout();
}

if(isLoggedin()){

    include_once 'tpl/tpl-index.php';

}else{

    include_once 'tpl/tpl-register.php';

}
