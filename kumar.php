<html>
<body><center>
<head><center>
<title> Student Data Display </title>
</head>
<h1 style=color:blue> Student Data Display</h1>
</body>
<?php
$server ="localhost";
$username = 'root';
$password ='';
$db ="stud";
$conn = new mysqli($server,$username,$password,$db);
$sql="select id,name from stud";
$resultset= $conn->query($sql);
if($resultset->num_rows>0)
{
while($row=$resultset->fetch_assoc())
{
echo "sname:".$row{'id'}."</br>";
echo "scourse:".$row{'name'}."</br>";
}
$conn->close();
}
?>
</center>
</html>