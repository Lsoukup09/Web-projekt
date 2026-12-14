<?php
$points = [18,14,12,30,27,9,21,15];
?>
<h1>Část A</h1>
<br>
<br>
<?php
$points[] =24;
echo "počet výsledků: ";
echo count($points);
echo ", první zápis: ";
echo $points[0];
echo ", Poslední zápis: ";
echo $points[8];
?>
<br>
<br>
<h1>Část B</h1>
<br>
<br>
<?php
foreach ($points as $point) {
echo $point;
echo ", ";
}
?>
<br>
<br>
<h1>Část C</h1>
<br>
<br>
<?php
$sum = 0;
$length = 0;
foreach ($points as $point) {
    $sum = ($sum + $points);
    $length ++;
}
$sum = ($sum / $length);
echo $sum;
?>
<br>
<br>
<h1>část E</h1>
