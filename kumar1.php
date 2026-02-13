<html>
<head>
<title> Check the ODD or EVEN numbers</title>
</head>
<body>
<form method = "post" >
<font size = "5">Enter a number to check if it is even or odd:</font>
<input type = "text" name = "number" />
<input type = "hidden" name="checker" value="true" />
<input type = "submit" value = "submit" />
</form>
<?PHP
if (isset($_POST['checker'])) {
$number = $_POST['number'];
if ($number % 2 == 0 ) {
echo "THE NUMBER IS EVEN";
}
if($number % 2 == 1 ) {
echo "THE NUMBER IS ODD";
}
if ($number == "") {
echo "PLEASE ENTER A NUMBER";
}
}
?>
</body>
</html>