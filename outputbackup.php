<!DOCTYPE html>
<html>
<body>

<center><h1>LIST OF GEEKHUB STAFF</h1></center>
<i>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "formdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM form";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo 
        
        "<hr> id: ". $row["id"]. 
         " -Firstname: ". $row["first_name"]. "<br> ",
         " -Last name: ". $row["last_name"]." <br>",
         " -Country: ". $row["country"]." <br>",
         " -Gender: " . $row["gender"] ."<br>";
    }
} else {
    echo "0 results";
}

$conn->close();
?>

</i>
</body>
</html>