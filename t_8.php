<?php
$ar = array(
    array(1, 2, 3, 'A'),
    array(1, 2, 'B', 'C'),
    array(1, 'D', 'E', 'F')
);

for($i = 0 ; $i<3 ; $i++)
{
    for($j = 0 ; $j<3-$i ; $j++)
    {
        echo $ar[$i][$j], " ";
    }
    echo "<br>";
}

for($i = 0 ; $i<3 ; $i++)
{
    for($j = 3-$i ; $j<4 ; $j++)
    {
        echo $ar[$i][$j], " ";
    }
    echo "<br>";
}
?>