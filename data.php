<?php
$db_server = "localhost";
$db_user = "root";
$db_pass = "NewPassword123!";
$db_name = "velo_nador"; 
$conn = "";
try {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
} catch (mysqli_sql_exception) {
    echo "Could not connect!";
}
