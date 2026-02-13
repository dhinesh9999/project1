<html>
<head><center>
<title>Fibonacci Series</title>
</head>
<h1 style=color:blue>Fibonacci Series</h1>
<form method="POST">
<label>Enter the Number</label>
<input type= "text" name= "t1">
<input type= "submit" name="check" value="check" /><br />
</form>
<?php
if (isset($_POST['check']))
{
$var=$_POST['t1'];
$a=0;
$b=1;
echo $a;
echo '<br>';
echo $b;

for($i=0;$i<=$var;$i++)
{
$c=$a+$b;
echo '<br>',$c;
$a=$b;
$b=$c;}
}?>
</center>
</body></html>