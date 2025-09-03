<?php

// 
session_start();
include "constants.php";
include BASE_PATH . "bootstrap/config.php";
include BASE_PATH . "libs/helpers.php";



try {
    $pdo = new PDO("mysql:host={$database_config->host};dbname=$database_config->dbname", $database_config->user, $database_config->pass);
    $pdo->exec("SET CHARACTER SET utf8");
    // return $pdo;
} catch (PDOException $error) {
   diepage('Connection failed : ' . $error->getMessage());
}



include BASE_PATH . "libs/lib-locations.php";
include BASE_PATH . "libs/lib-users.php";
include BASE_PATH . "libs/lib-adm.php";
include BASE_PATH . "libs/zarinpal_function.php";
include BASE_PATH . "libs/cron_job.php";
include BASE_PATH . "time/jdf.php";
// include BASE_PATH . "libs/lib-userAccount.php";

// session_destroy();