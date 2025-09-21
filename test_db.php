<?php
require_once 'config/database.php';

if ($conn) {
    echo "Database connection successful!";
    $conn->close();
} else {
    echo "Database connection failed!";
}
?>
