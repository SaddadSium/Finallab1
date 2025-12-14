<?php
$a = 10;
$b = 20;
$c = 11;

if($a > $b && $a > $c) {
    echo "Largest is : a = $a";
} else if($b > $a && $b > $c) {
    echo "Largest is : b = $b";
} else {
    echo "Largest is : c = $c";
}
?>