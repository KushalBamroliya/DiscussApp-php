<?php
$conn = new mysqli('localhost', 'root', '', 'discuss');

if($conn->connect_errno){
    die('not connect db');
}

?>