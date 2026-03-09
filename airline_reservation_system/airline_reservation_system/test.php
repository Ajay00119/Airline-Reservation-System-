<?php
$conn = pg_connect("host=localhost dbname=airline user=postgres password=team11");

if (!$conn) {
    die("Connection failed: " . pg_last_error());
}else{
    echo "Connected successfully";
}

?>