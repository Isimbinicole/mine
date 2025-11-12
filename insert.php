<?php
include "connection.php"; // connect to DB

// Get data from form
$firstname = $_POST['firstname'];
$lastname  = $_POST['lastname'];
$age       = $_POST['age'];
$telephone = $_POST['telephone'];
$sex       = $_POST['sex'];
$email     = $_POST['email'];

// Insert into database
$sql = "INSERT INTO student (firstname, lastname, age, telephone, sex, email)
        VALUES ('$firstname', '$lastname', '$age', '$telephone', '$sex', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "New student registered successfully! <br>";
    echo "<a href='select.php'>View Students</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
