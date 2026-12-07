<?php
$arr=array(30,20,50,25,10,5);
$max=$arr[0];

foreach($arr as $values)
{
	if($values > $max)
		$max=$values;
}
echo "largest value in array is ".$max;
?>
