<?php

$conn=mysqli_connect("localhost", "root", "", "assignment","3306");

if(mysqli_connect_errno())
{
    echo "connection Fail".mysqli_connect_error();
}

?>