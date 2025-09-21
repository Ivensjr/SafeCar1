<?php
if(function_exists('imagecreatefromjpeg')){
    echo "GD ativado!";
} else {
    echo "GD não está ativado.";
}
?>