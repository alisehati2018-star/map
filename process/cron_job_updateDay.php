<?php

$handle = fopen('/home/qeshmgps/public_html/cron.log', 'a');
fwrite($handle, date('Y-m-d G:i:s') . "\n");
fclose($handle);

include '../bootstrap/init.php';

reduce_dayPayment_database();