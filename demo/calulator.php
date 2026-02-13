<?php
if(isset($_POST['disp']))
{
    $f=$_POST['f'];
    $s=$_POST['s'];
    switch(sch)
    {
        case'ADDITION'
        $res=$f+$s;
        break;
        case'SUBTRACTION'
        $res=$f-$s;
        break;
        case'MULTIPULATION'
        $res=$f*$s;
        break;
        case'DIVITION'
        $res=$f/$s;
        break;
    }
}
<html>
<body bg color="gold">
<from action=methe="POST">
<table align="center"border="3"width="20%"<br><br>
<hr bg color="forest green"><td align="center"coldpan="2">
<font color="white"face="arial black"size="5">CALCULATOR>/font></td>
</tr><tr><td><input type="botton"value="enter first input"></td<td>
<input type="text"
name=<"f"></td></tr>
<tr><td><input type="botton"value="enter second input"></td><td>
<input type="text"
name=<"s"></td></tr>
<tr><td><input type="botton"value="select your choice"><td><td><center>
<select name="ch">
<option>ADDITION</option>
<option>SUBTRACTION</option>
<option><MULTIPULACTION</option>
<option>DIVITION</option>
<center></select></td></tr>
<tr><td><input type="summit"value="RESULT"
name="dis"></td><td><input type="text"value=
<?php echo@$res;?>readonly="tree"/></td></tr></table>
</body>
</html>