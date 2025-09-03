<?php

if (!isset($_POST['location'])) {
    header("Location: " . file_get_contents("loc.txt"));
    echo "data read ok";
    exit();
}

$Data = explode(",", $_POST['location']);
$lat  = convert($Data[3]);
$lon  = convert($Data[5]);
$addr = "https://www.google.com/maps/@";

file_put_contents("loc.txt", $addr . $lat . "," . $lon . ",18z");
echo "Data logged";

function convert($in)
{
    $string = explode(".", $in / 100);       
    $dgree = $string[0] * 60;   
    $string[1] = $string[1] * (pow(10, 6 - count(str_split($string[1]))));
    $min       = ($string[1] / 10000);
    $min       = $min + $dgree; 
    return $min / 60;
}

?>