<?php

$username = $_POST['Username'];
$password = $_POST['Password'];

if($username == "admin" && $password == "123")
{
    header("Location: beranda.php");
}
else
{
    echo "Login gagal";
}

?>