<?php

    $serverName = "localhost";
    $userName = "root";
    $password = "";
    $dbName = "FarmToHome";

    $conn = mysqli_connect($serverName, $userName, $password, $dbName);
    if (!$conn)
    {
        die("Connection failed: " . mysqli_connect_error());
    }

?>
