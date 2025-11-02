<?php
// Include the database connection file
include("db_connection.php");

$dropColumns = "ALTER TABLE customers
DROP COLUMN `check_in`,
DROP COLUMN `check_out`";

if ($conn->query($alterTable) === TRUE) {
    echo "Table customers altered successfully";
} else {
    echo "Error altering table: " . $conn->error;
}

// Close the database connection
mysqli_close($connect);
?>