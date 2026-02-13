<html>
<html>
<head>
<title>Check if a Number is Odd or Even</title>
</head>
<body>
<form method="post">
<label for="number" style="font-size: 20px;">Enter a number to check if it is even or odd:</label>
<input type="text" id="number" name="number" />
<input type="submit" value="Submit" />
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$number = $_POST['number'];
if (empty($number) && $number !== '0') {
echo "Please enter a number.";
} 
elseif (!is_numeric($number)) {
echo "Please enter a valid number.";
}
else {
if ($number % 2 == 0) {
echo "The number is even.";
}
else {
echo "The number is odd.";
}
}
}
?>
</body>
</html>
