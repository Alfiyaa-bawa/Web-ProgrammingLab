<?php
$a=array("Alfiya"=>54,"Akhila"=>50,"Nasrin"=>7,"Sahil"=>55);
echo"<h1>Array before sorting </h1><br>";
print_r($a);
echo "<br>";
asort($a);
echo"<br><h1> Array After Ascending sorting </h1><br>";
print_r($a);
echo "<br>";
ksort($a);
echo"<br><h1> Array After descending sorting </h1><br>";
print_r($a);
?>
