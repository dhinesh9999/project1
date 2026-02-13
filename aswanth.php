
<html>
<head>
    <title>Student Data Display</title>
    <style>
        h1 {
            color: blue;
        }
        .container {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="2CS">
        <h1>Student Data Display</h1>
        <?php
        $server = "localhost";
        $username = 'root';
        $password = '';
        $db = "2CS";
        
 
        $conn = new mysqli($server, $username, $password, $db);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT id, name FROM stud";
        $resultset = $conn->query($sql);

        if ($resultset->num_rows > 0) {
            while($row = $resultset->fetch_assoc()) {
                echo "2CS: " . $row['NAME'] . "<br>";
                echo "2CS: " . $row['ROLL NO'] . "<br><br>";
            }
        } else {
            echo "2CS:";
        }

  
        $conn->close();
        ?>
    </div>
</body>
</html>
