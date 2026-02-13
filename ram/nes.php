<html>
<head>
<body>
<form method="POST">
    First Value: <input type="text" name="f"><br>
    Second Value: <input type="text" name="s"><br>
    <input type="submit" value="Submit">
</form>
</body>
</head>
</html>

<?php
if ($_POST) {
    $a = $_POST['f'];
    $b = $_POST['s'];

    function big($a, $b) {
        if ($a > $b) {
            return $a;
        } else {
            return $b;
        }
    }

    function large($a, $b) {
        $n = big($a, $b);
        echo '<br><br><table align="center" border="3"><tr align="center"><td>';
        echo '<h1><font color="darkblue">Nesting Function</font></h1>';
        echo '<b><u>Given Values:</u></b><br><br>First Value &nbsp;&nbsp;&nbsp; =$a';
        echo "<br>Second Value =$b";
        echo '<br><h3><font color="darkred" face="cooper black">Large value =';
        echo " $n</font></h3></td></tr></table>";
    }

    large($a, $b);
}
?>
