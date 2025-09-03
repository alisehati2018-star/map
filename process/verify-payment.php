<?php
include '../bootstrap/init.php';

$phoneNumber = $_GET['ph'];
$time_payment = $_GET['time_payment'];
if ($time_payment == 1) {
	$time_subscription = 180;
	$days_subscription = 'شش ماه';
} elseif ($time_payment == 2) {

	$time_subscription = 360;
	$days_subscription = 'یک سال';
} else {
	$time_subscription = 0;
}


$user_payment = $_GET['user_payment'];
// echo $time_payment . '<br>' . $user_payment;


$MerchantID 	= "86e4f3d2-404a-11e7-9922-000c295eb8fc";
$Amount 		= $_GET['amount'];
$ZarinGate 		= false;
$SandBox 		= false;

$zp 	= new zarinpal();
$result = $zp->verify($MerchantID, $Amount, $SandBox, $ZarinGate);

if (isset($result["Status"]) && $result["Status"] == 100) {

	update_verified_paymentDay($user_payment, $time_subscription);
	update_paid($user_payment,$Amount);
	// Success
	// echo "<div class='transaction'>";
	// echo "تراکنش با موفقیت انجام شد";
	// echo "<br />مبلغ : " . $result["Amount"];
	// echo "<br />مدت زمان خریداری شده : " .  $days_subscription;
	// echo "<br />کد پیگیری : " . $result["RefID"];
	// echo "</div>";
	echo '

	<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تراکنش</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="transaction">
        <p class="text-center success">تراکنش با موفقیت انجام شد</p>
        <p>مبلغ : '. $result["Amount"].' تومان</p>
        <p>مدت زمان خریداری شده : '. $days_subscription .'</p>
        <p>کد پیگیری : '. $result["RefID"] .'</p>
        <a href="'.BASE_URL.'?map='.$phoneNumber.'" class="btn-payment-success">تایید</a>

    </div>
</body>

</html>

	';
} else {
	// error
	// echo "پرداخت ناموفق";
	// echo "<br />کد خطا : " . $result["Status"];
	// echo "<br />تفسیر و علت خطا : " . $result["Message"];

	echo '

	<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تراکنش</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="transaction">
        <p class="text-center error-color">پرداخت ناموفق</p>
        <p>کد خطا : '. $result["Status"].'</p>
        <p>تفسیر و علت خطا : '. $result["Message"] .'</p>
        <a href="'.BASE_URL.'?map='.$phoneNumber.'" class="btn-payment-success">تایید</a>

    </div>
</body>

</html>

	';
}




// $Amount = 80000; //Amount will be based on Toman
// $Authority = $_GET['Authority'];
// if ($_GET['Status'] == 'OK') {

// $client = new SoapClient('https://sandbox.zarinpal.com/pg/services/WebGate/wsdl', ['encoding' => 'UTF-8']);

// $result = $client->PaymentVerification([
// 	'MerchantID' => $MerchantID,
// 	'Authority' => $Authority,
// 	'Amount' => $Amount,]);
// }

// if ($result->Status == 100) {
//     echo 'تراکنش موفقیت آمیز بود . شمارهه پیگیری:'.$result->RefID;
// 	echo "<br />مبلغ : ". $result->Amount;
// }
// else {
// 	echo 'ترانکش با خطا مواجه شد . وضعیت : '.$result->Status;
// }
// // else {
// // 	echo 'عملیات پرداخت توسط کاربر لغو شد.';
// // }

// // var_dump($result["Amount"]);
