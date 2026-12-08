<html>
<head>
<title></title>
<style> 
	input{
		border:solid 2px;
		padding:5px;
		font-size:28px;
	      }
</style>
</head>
<body>
<h1>PHP-calculate Electricity Bill</h1>
<form method="POST">
<input type="number" width="10px" name="units" placeholder="please enter no. of units"/>
<input type="submit" name="unitsubmit" value="submit"/>
</form>
</body>

<?php
$result_str=$result="";
if(isset($_POST['unitsubmit']))
{
	$units=$_POST['units'];
if(!empty($units))
{
	$result=calculate_bill($units);
	$result_str='<h2>Total amount of '.$units.'-'.$result."</h2>";
	echo $result_str;
}
}
function calculate_bill($units)
{
	$unit_cost_first = 3.50;
	$unit_cost_second = 4.00;
	$unit_cost_third = 5.20;
	$unit_cost_fourth = 6.50;
	if($units<=50)
	{
		$bill=$units*$unit_cost_first;
	}
	elseif($units > 50 && $units <= 100)
	{
		$temp =50*$unit_cost_first;
		$remaining_unit = $units-50;
		$bill =$temp+($remaining_unit*$unit_cost_second);
	}
	elseif($units > 100 && $units <=200)
	{
		$temp =(50*3.5)+(50*$unit_cost_second);
		$remaining_unit = $units-150;
		$bill =$temp+($remaining_unit*$unit_cost_third);
	}
	else
	{
		$temp=(50*3.5)+(100*$unit_cost_second)+(100*$unit_cost_third);
		$remaining_unit = $unit-250;
		$bill=$temp+($remaining_unit*$unit_cost_fourth);
	}
return number_format($bill, 2, '.', '');
}
?>
</html>
	
	
	
	
	    
