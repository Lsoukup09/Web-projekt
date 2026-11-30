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
    $grades = [1,2,1,3,2,1,4,]
    foreach($grades as $grade) {
        $sum = $sum + $grade;
    }

?>

