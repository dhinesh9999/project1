<!DOCTYPE html>
<html>
<head>
    <title>Student Data Display</title>
    <style>
        body {
            text-align: center;
            font-family: Arial, sans-serif;
        }
        h1 {
            color: blue;
        }
    </style>
</head>
<body>
    <h1>Student Data Display</h1>

    <?php
    // Database credentials
    $server = "localhost";
    $username = "root";
    $password = "";
    $db = "stud";

    // Create connection
    $conn = new mysqli($server, $username, $password, $db);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query
    $sql = "SELECT id, name FROM stud";
    $resultset = $conn->query($sql);

    // Display results
    if ($resultset->num_rows > 0) {
        while ($row = $resultset->fetch_assoc()) {
            echo "<p><strong>ID:</strong> " . $row['23sucs024'] . "<br>";
            echo "<strong>Name:</strong> " . $row['Karan'] . "</p>";
        }
    } else {
        echo "<p>No records found.</p>";
    }

    // Close connection
    $conn->close();
    ?>
</body>
</html>
