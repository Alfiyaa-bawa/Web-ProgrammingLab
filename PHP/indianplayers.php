<?php
$indianplayers= array("MS Dhoni","Sachin Tendulkar","Virat Kohli","Ravindra Jadeja","Sanju Samson");
echo "<table border='1'>
	<tr>
		<th>SL NO</th>
		<th>Player Name</th>
	</tr>";
$i=1;
foreach($indianplayers as $players)
{
	echo " <tr>
			<td> $i </td>
			<td> $players</td>
		</tr>";
		$i++;
}
echo "</table>";
?>

