<!DOCTYPE html>
<html>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="output.css">
    <!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> -->
  <script src="https://cdn.tailwindcss.com"></script>
   <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    
<body>
<!-- Add navigation at the top of output.php -->
<div style="margin-bottom: 20px;">
    <a href="index.php" style="color: blue; text-decoration: none; margin-right: 15px;">
        ← Add New Staff
    </a>
    <a href="output.php" style="color: blue; text-decoration: none;">
        Refresh List
    </a>
    <a href='update.php?id=" . $row['id'] . "'>Update</a> | 
    <a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>

</div>



<center><h1 class="text-2xl font-bold my-4">LIST OF GEEKHUB STAFF</h1></center>

<i>

   <div class="flex flex-col gap-4 p-4 border border-gray-200 rounded-lg shadow">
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

$sql = "SELECT * FROM form ORDER BY id DESC";
$result = $conn->query($sql);


if ($result->num_rows > 0) {
    // output data of each row
    echo "<div class='grid grid-cols-1 md:grid-cols-3 gap-6 p-6'>";
    while($row = $result->fetch_assoc()) {
        echo
 
        "   <span class='flex flex-col p-4 border border-gray-200 rounded-lg shadow bg-white '> id: ". $row["id"]. "<br>",
         " -Firstname: ". $row["first_name"]. "<br> ",
         " -Last name: ". $row["last_name"]." <br>",
         " -Position: ". $row ["position"] . " <br>", 
         " -Email:" . $row["email"] . "<br>",
         " -Country: ". $row["country"]." <br>",
         " -Gender: " . $row["gender"] ."<br></span>";
    } 
    echo "</div>";
} else {
    echo "0 results";
} 

$conn->close();

?>


   </div>
</i>
</body>
</html>



