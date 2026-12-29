<?php
function formatPrix($centimes){
 $some =number_format($centimes / 100,2).' MAD' ;
 return $some;
};
echo formatPrix(8000);