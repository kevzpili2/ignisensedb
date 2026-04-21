<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ignisense_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Using $_REQUEST allows testing via Browser URL AND ESP32 POST
if (isset($_REQUEST['temperature']) && isset($_REQUEST['humidity'])) {
    $temperature = $_REQUEST['temperature'];
    $humidity = $_REQUEST['humidity'];
    
    $sql = "INSERT INTO sensor_data (temperature, humidity) VALUES ('$temperature', '$humidity')";

    if ($conn->query($sql) === TRUE) {
        echo "Success! Data inserted into ignisense_db.";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "API is active. Waiting for temperature and humidity data...";
}

$conn->close();
?>