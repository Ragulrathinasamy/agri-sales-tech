<?php

$host = 'localhost';

$username = 'root'; 

$password = '';     

$dbname = 'bcomca'; 

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) 
{
    
die("Connection failed: " . $conn->connect_error);

}



if ($_SERVER["REQUEST_METHOD"] === "POST") 
{
   

 $name = htmlspecialchars($_POST['name']);
    
$email = htmlspecialchars($_POST['email']);
    
$phone = htmlspecialchars($_POST['phone']);
    
$address = htmlspecialchars($_POST['address']);
    
$city = htmlspecialchars($_POST['city']);
    
$state = htmlspecialchars($_POST['state']);
   
 $zip = htmlspecialchars($_POST['zip']);
    
$card_number = htmlspecialchars($_POST['card_number']);
    
$expiry_date = htmlspecialchars($_POST['expiry_date']);
    
$cvv = htmlspecialchars($_POST['cvv']);

   

    $sql = "INSERT INTO customers (name, email, phone, address, city, state, zip, card_number, expiry_date, cvv)
            VALUES ('$name', '$email', '$phone', '$address', '$city', '$state', '$zip', '$card_number', '$expiry_date', '$cvv')";

    
if ($conn->query($sql) === TRUE) 
{
       
 echo '<p style="text-align: center;">Customer details successfully saved!</p><a href="about.html">
<button style="margin-down">go to home page</button></a><p>Thank You For your Order</p>';
   
} 
else 
{
       
 echo "Error: " . $sql . "<br>" . $conn->error;
    
}
} 
else
 {
  
  echo "Invalid request method.";

}
$conn->close();

?>