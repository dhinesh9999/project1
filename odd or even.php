<html/>
<body>
<center>
<h1> odd or even <h/1>
<from action ="even.php" method = "post">
<input type = "text"name="t1">
<input type = "submit"name="ok"value="ok">
</from>
<?php
if (isset ($_POST['ok']))
{
$n=$_POST['T1'];
if($n %2 == 0)
echo"the result is even";
else
echo"the result is odd";
}
?>
</center>
</body>
</html>