<?php


// کم کردن روز از جدول دیتابیس هر 24 ساعت ، ساعت 24 شب
function reduce_dayPayment_database(){
    global $pdo;
    $sql = "UPDATE `users` SET `payment_day` = payment_day - :oneDay WHERE payment_day != 0";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([':oneDay'=> 1]);
    if($stmt->rowCount()){
        return true;
    }else{
        return false;
    }
}
