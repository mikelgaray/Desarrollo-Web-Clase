<?php
function generarCodigo(){
$file = 'last_id.txt';
if (file_exists($file)) {
    
    $last_id = file_get_contents($file);
    $number = (int) substr($last_id, 1); 
    $number++;
    $new_id = 'a' . str_pad($number, 2, '0', STR_PAD_LEFT); 
} else { 
    $new_id = 'a01';
}


file_put_contents($file, $new_id);
return $new_id;
}


?>


