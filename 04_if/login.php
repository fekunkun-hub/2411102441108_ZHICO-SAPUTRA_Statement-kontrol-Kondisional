<?php
$username = $_POST['username'];
$password = $_POST['pass'];

if (($username == "ziko") && ($password == "ZIKO123") ||
    (($username == "amir") && ($password == "passamir"))) {
    echo "Login sukses";
} else {
    echo "Login gagal";
}
?>