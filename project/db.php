<?php

$mysqli = @new mysqli('localhost', 'root', '', 'project'); 
if ($mysqli->connect_errno) {
    http_response_code(500);
    exit('DB connect failed: ' . $mysqli->connect_error);
}

$mysqli->set_charset('utf8mb4');
?>
