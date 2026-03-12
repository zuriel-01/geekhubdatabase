<?php
// insert.php - WORKING VERSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get ALL form data including position
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $position = $_POST['position'];     // ← Make sure this line exists
    $country = $_POST['country'];
    $address = $_POST['address'];
    
    // Database connection
    $conn = new mysqli("localhost", "root", "", "formdb");
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // IMPORTANT: The column names here must match your database EXACTLY
    $sql = "INSERT INTO form (first_name, last_name, gender, email, position, country, address) 
            VALUES ('$first_name', '$last_name', '$gender', '$email', '$position', '$country', '$address')";
    
    if ($conn->query($sql) === TRUE) {
        // Success - redirect to output page
        header("Location: output.php");
        exit();
    } else {
        // Error - show what went wrong
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
} else {
    // If someone tries to access insert.php directly
    header("Location: index.php");
    exit();
}
?>