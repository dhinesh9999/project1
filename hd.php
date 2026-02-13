<html>

<head><center>
<title> Simple Interest </title>
</head>

<h1 style=color:blue> Simple Interest</h1>

<form method="POST">
<label>Enter the P value</label>
<input type= "text" name= "t1"><br>
<label>Enter the N value</label>
<input type= "text" name= "t2"><br>
<label>Enter the R value </label>
<input type= "text" name= "t3"><br>
<input type= "submit" name="check" value="check" /><br />
</form>
<?php
if (isset($_POST['check']))
{
$v1=$_POST['t1'];
$v2=$_POST['t2'];
$v3=$_POST['t3'];

if(is_numeric($v1))
{
if(is_numeric($v2))
{
if(is_numeric($v3))
{
$si=$v1+$v2+$v3/100;
}
}
}
echo " Simple Interest value is".$si;

}
?>
</center>
</body>
</html>