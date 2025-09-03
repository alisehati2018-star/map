<?php
include_once 'jdf.php';

echo jdate('@H:i:s',time(),'','','en');

$date = jdate("|Y/m/d|N",'','','','en');
echo $date;



// output : 1396-7-13
?>