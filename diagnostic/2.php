<?php 
function formatPrix($centimes){
    return $centimes/100 . " MAD";
}

echo formatPrix(8000);