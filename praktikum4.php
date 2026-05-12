<?php

$bilangan = 0;

for ($i=1; $i <= 5; $i++) { 
 # code...
 echo "Bilangan sekarang adalah bilangan $bilangan <br>" . " $bilangan + $i = ";
 $bilangan = $bilangan + $i;

 echo $bilangan . "<br>";
}