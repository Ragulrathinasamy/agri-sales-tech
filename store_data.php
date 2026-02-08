<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
   
    $servername = "localhost";
    $username = "root"; 
    $password = "";     
    $dbname = "bcomca"; 
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $stmt = $conn->prepare("INSERT INTO orders (amt, amt2, amt3, amt4, amt5, amt6, amt7) VALUES  (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "ddddddd",
        $data['amt'],
        $data['amt2'],
        $data['amt3'],
        $data['amt4'],
        $data['amt5'],
        $data['amt6'],
        $data['amt7']);
    if ($stmt->execute()) {
        echo "Data saved successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
} else {
    echo "No data received!";
}
?>
