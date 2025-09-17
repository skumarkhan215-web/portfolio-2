<?php
$min = 26;
$max = 70;
$rem = "";
$pass = "";

$PYTHON = (int)$_GET["PYTHON"];
$ADP = (int)$_GET["ADP"];
$DAM = (int)$_GET["DAM"];
$PHP = (int)$_GET["PHP"];
$WID = (int)$_GET["WID"];

$sub = array("PYTHON", "ADP", "DAM", "PHP", "WID");
$marks = array($PYTHON, $ADP, $DAM, $PHP, $WID);

echo "<table border=1>";
echo "<tr>
        <th>Sub Code</th>
        <th>Sub Name</th>
        <th>Min Marks</th>
        <th>Max Marks</th>
        <th>Marks Obtained</th>
        <th>Remarks</th>
      </tr>";

$sum = 0;
$pass = "pass";

for ($i = 0; $i < 5; $i++) {
    if ($marks[$i] < $min) {
        $rem = "fail";
        $pass = "fail";  
    } else if ($marks[$i] <= $max) {
        $rem = "pass";
    } else {
        $rem = "invalid marks";
        $pass = "invalid";
    }

    echo "<tr>
            <td>" . ($i + 1) . "</td>
            <td>$sub[$i]</td>
            <td>$min</td>
            <td>$max</td>
            <td>$marks[$i]</td>
            <td>$rem</td>
          </tr>";

    $sum += $marks[$i];
}

echo "<tr>
        <td colspan=4>Total</td>
        <td colspan=2>$sum</td>
      </tr>";

secho "<tr>
        <td colspan=6>Result: $pass</td>
      </tr>";

echo "</table>";
?>
