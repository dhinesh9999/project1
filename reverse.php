<html>
<head>
    <title>Reverse the Number</title>
</head>
<body>
    <center>
        <h1 style="color:blue;">Reverse the Number</h1>
        <form method="POST">
            <label>Enter the Number</label>
            <input type="text" name="t1">
            <input type="submit" name="check" value="check" /><br />
        </form>
        <?php
        if(isset($_POST['check'])) {
            $n = $_POST['t1'];
            $s = 0;
            while($n > 0) {
                $r = (int)($n % 10);
                $s = ($s * 10) + $r;
                $n = (int)($n / 10);
            }
            echo "The Reverse Number is = " . $s;
        }
        ?>
    </center>
</body>
</html>
