<?php
$host_name = 'localhost';
$username = 'root';
$password = '';
$db_name = 'data';

$db = mysqli_connect($host_name, $username, $password, $db_name);

if($db->connect_error){
    echo 'gagal terhubung';
    die('');
}

?>