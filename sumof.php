<html>
<head>
    <title>Sum of Digits</title>
</head>
<body>
    <center>
        <h1 style="color:blue;">Sum of Digits</h1>
        <form method="POST">
            <label>Enter the Number</label>
            <input type="text" name="t1">
            <input type="submit" name="check" value="Check" /><br />
        </form>
        <?php
        if (isset($_POST['check'])) {
            $n = $_POST['t1'];
            $s = 0;
            while ($n > 0) {
                $r = (int)($n % 10);
                $s = $s + $r;
                $n = (int)($n / 10);
            }
            echo "SUM OF DIGIT IS = " . $s;
        }
        ?>
    </center>
</body>
</html>
