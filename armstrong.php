<html>
 <body>
 <from method="post">
enter the number:
<input type ="number"name="number">
<input type="submit"value="submit">
</from>
</body>
</html>
<?php
if ($_POST)
{
$number=$_POST['number'];
$a=$number;
$sum=0;
while($a!=0)
{
$rem=$a%10;
$sum=$sum+($rem*$rem*$rem);
$a=$a/10;
}
if($number==$sum)
{
echo "yes $number an armstrog number";
}
else
{
echo "$number is not an armstrong number";
}
  }
?>




























