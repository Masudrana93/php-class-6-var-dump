
<h2>Variable er Data type (string/integer/float/bolean/null) check korar jonno "var_dump ()" function use kora hoy</h2>

<?php 

$name = "Rana Masud";

var_dump($name); // var_dump er output dekhar jonno alada echo use korte hoyna. she nijey output show kore. ata shodo data type check korar jonno use kora hoy.

//  string(4) "Rana" ------ akhane she 3 ta information akshate output hishebe dekhiyeche.[No-1. data type (string), No-2. value er character(4), No-3. value (Rana) ]

echo "<br>";

$num = 20;
var_dump($num);

//int(20) -----  akhane she 2 ta information akshate output hishebe dekhiyeche.[No-1. data type (int), No-2. value (20) ]

echo "<br>";

$is_admin = true;

var_dump($is_admin);

//bool(true) -------  akhane she 2 ta information akshate output hishebe dekhiyeche.[No-1. data type (bool), No-2. value (true) ]

echo "<br>";

//Akshate onek golo data type check

var_dump($name, $num, $is_admin);

?>