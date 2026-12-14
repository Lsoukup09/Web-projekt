<h1>Úkol A,B</h1>
<br>
<?php
    $movies = ["Pelíšky","LOTR","Sedm","Na Plech"];
    echo $movies[0];
?>
<br>
<?php
    echo $movies[3];
?>
<br>
<br>
<?php
    $movies[] = "Bullet train";
    echo count($movies);
?>
<br>
<br>
<?php
    echo "<pre>";
    print_r($movies);
    echo "</pre>";
?>
<br>
<br>
<h1>Úkol C </h1>
<br>
<br>
<?php
    $sum = 0;
    $grades = [1,2,1,3,2,1,4,];
    foreach($grades as $grade) {
        $sum = $sum + $grade;
    }

?>
<br>
<br>
<h1>Úkol E</h1>
<br>
<br>
<?php
    $produkt =[
        "nazev" => "Máslo",
        "kategorie" => "Mléčné výrobky",
        "cena" => 500,
        "skladem" => true,
        ];

?>

<table border="1">
    <tr><th>Klíč</th><th>Hodnoty</th></tr>
    <?php
        foreach($produkt as $parametr => $hodnota) {
            echo "<tr><td>$parametr</td><td>$hodnota</td></tr>";
        }
    ?>

</table>
<br>
<br>
<h1>Úkol F</h1>
<br>
<br>

<?php
    $cupons = ["LETO20","STUDENT15","VIP50"];
    $enteredCupon = "STUDENT15";
    if (in_array($enteredCupon,$cupons)){
    echo  $enteredCupon;
    echo " Je platný slevový kód.";
    }
    else{
        echo $enteredCupon;
        echo " Není platný slevový kód";
    }
?>
<br>
<br>
<h1>Úkol G</h1>
<br>
<br>
<?php
$points = [12, 18, 25, 30];
echo $points;
foreach ($points as $points) {
//echo "Body: $points<br>
}
echo "Poslední hodnota: " . $points[4];

