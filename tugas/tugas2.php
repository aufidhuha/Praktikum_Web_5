<?php

$bilangan = 0;

for ($i=2; $i <= 50; $i++) { 
 # code...
 echo "Bilangan sekarang adalah bilangan $bilangan <br>" . " $bilangan + $i = ";
 $bilangan = $bilangan + $i;

 echo $bilangan . "<br>";
}