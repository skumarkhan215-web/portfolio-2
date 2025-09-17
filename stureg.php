<?php
echo"STUDENT REGISTRATION DETAILS ARE:<br><br>";
if(isset($_POST['submit']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$phno=$_POST['phno'];
$city=$_POST['city'];
$gen=$_POST['gen'];
$hob=$_POST['hob'];
$pwd=$_POST['pwd'];
echo"name:$name<br>";
echo"email:$email<br>";
echo"phno:$phno<br>";
echo"city:$city<br>";
echo"gender:";
if($gen=="f")
echo"female";
else
echo"male";
echo"<br>hobbies:<br>";
$i=0;
while($i<count($hob))
{
echo $hob[$i]."<br>";
$i++;
}
}
?>



