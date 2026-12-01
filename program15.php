<?php
echo "<center><h3>Indian Cricket Players</h3>";
$players=array("Virat Kohli", "Rohit Sharma", "MS Dhoni", "KL Rahul", "Jasprit Bumrah");
echo "<table border='1' cellpadding='15' style='border-collapse:collapse; text-align:center; width:240%; max-width:700px;'>";

echo "<tr style='background-color:darkgreen; color:white;'>
        <th>Sl.No</th>
        <th>Player Name</th>
      </tr>";
$i = 1;
foreach($players as $name)
{
    echo "<tr style='background-color:lightyellow; color:darkgreen;'>";
    echo "<td>$i</td>";
    echo "<td>$name</td>";
    echo "</tr>";
    $i++;
}
echo "</table></center>";
?>
