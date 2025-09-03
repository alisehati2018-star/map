<?php
include '../bootstrap/init.php';


$dataCheckBox = $_POST['id-check'];
$id_user_payment = '';
if (!empty($dataCheckBox)) {
    foreach ($dataCheckBox as $val) {
        $id_user_payment .=  $val . ',';
    }
}
$result_user_payment = substr($id_user_payment, 0, -1);
// update_verified_paymentDay($result);


// $count = 0;
// $extra_ids = '';
// foreach ($result as $id) {
//     if($count > $Save_the_number_location){
//         $extra_ids .= $id->id . ',';
//     }
//     $count++;
// }

// else {
//     // $checkBox = count($dataCheckBox);

//     // for ($i = 0; $i < $checkBox; $i++) {
//     //     echo ($dataCheckBox[$i] . " ");
//     // }
// }
// if($_POST['time-payment'] == 1){
//     echo "شش ماهه";
// }
// elseif($_POST['time-payment'] == 2){
//     echo "یک ماهه";
// }
$phoneNumber_payment = $_POST['phoneNumber_payment'];

$hashPhoneNumber = encrypt_decrypt($phoneNumber_payment, 'encrypt');
// echo $phoneNumber_payment;
$time_payment= $_POST['time-payment'];
// echo $time_payment;
// $Amount_payment .= substr();
$Amount_payment = $_POST['price_payment'];
$Amount_payment = str_replace(",", "", $Amount_payment);
$Amount_payment = trim(str_replace("تومان", "", $Amount_payment));

// var_dump($Amount_payment);

// die;

// var_dump($CallbackURL);


// die;

$MerchantID     = "86e4f3d2-404a-11e7-9922-000c295eb8fc";
$Amount         = $Amount_payment;
$Description     = "تراکنش زرین پال";
$Email             = "";
$Mobile         = "";
$CallbackURL     =  BASE_URL . 'process/verify-payment.php?amount='.$Amount.'&time_payment='.$time_payment.'&user_payment='.$result_user_payment.'&ph='.$hashPhoneNumber ;
$ZarinGate         = false;
$SandBox         = false;

$zp     = new zarinpal();
$result = $zp->request($MerchantID, $Amount, $Description, $Email, $Mobile, $CallbackURL, $SandBox, $ZarinGate);

if (isset($result["Status"]) && $result["Status"] == 100) {
    // Success and redirect to pay
    $zp->redirect($result["StartPay"]);
} else {
    // error
    echo "خطا در ایجاد تراکنش";
    echo "<br />کد خطا : " . $result["Status"];
    echo "<br />تفسیر و علت خطا : " . $result["Message"];
}



// $Amount = $Amount_payment; // Toman - Required
// $Description = 'توضیحات تراکنش'; // Required
// $Email = 'example@gmail.com'; // Optional
// $Mobile = $phoneNumber_payment; // Optional
// // $CallbackURL =  BASE_URL . 'process/verify-payment.php?amount='.$Amount;
// $client = new SoapClient('https://sandbox.zarinpal.com/pg/services/WebGate/wsdl', ['encoding' => 'UTF-8']);

// $result = $client->PaymentRequest([
// 	'MerchantID' => $MerchantID,
// 	'Amount' => $Amount,
// 	'Description' => $Description,
// 	'Email' => $Email,
// 	'Mobile' => $Mobile,
// 	'CallbackURL' => $CallbackURL,]);

// //Redirect to URL You can do it also by creating a form
// if ($result->Status == 100) {
// Header('Location: https://sandbox.zarinpal.com/pg/StartPay/'.$result->Authority);
// } else {
// echo'ERR: '.$result->Status;
// }
