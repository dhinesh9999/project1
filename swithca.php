<html>
<head>
<title>swith case</title>
</head>
<center>
<body>
<center>
<h1 style=color:red>swith</h1>
<from method="POST">
<h2> login from</h2>
<lable>enter the data</lable>
<input type="text"name="t1">
<input type="Submit" name="check" value="check"/><br/>
</from>
<?php
if(isset($_POST['check']));
{$var=$_POST['t1'];
switch($var)
{
case 1:
echo "the class name is 1 it";
break;
case 2:
echo "the class name is 2 it";
break;
case 3:
echo "the class name is 3 it";
break;
default;
echo "enter the correct choice";
}
}
?>
</center>
</body>
</html>