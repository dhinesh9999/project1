<!DOCTYPE html>
<html>
<head>
</head>
<body>
function Palindrome($number){
$temp = $number;
$new = 0;
while (floor($temp)) {
$d = $temp % 10;
$new = $new * 10 + $d;
$temp = floor($temp / 10);
}
return $new;
}
if ($_SERVER['REQUEST_METHOD'] =='POST'){
$input = $_POST['number'];
$num = Palindrome($input);
if($input == $num) {
echo "$input is a palindrome number";
} else {
echo "$input is not a palindrome";
}}
?>
</body>
</html></html>