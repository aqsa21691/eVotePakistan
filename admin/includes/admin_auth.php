<?php

session_start();

require_once "admin_config.php";

$cnic=$_POST['cnic'];

$password=$_POST['password'];

$stmt=$conn->prepare("

SELECT *

FROM admin

WHERE cnic=?

");

$stmt->execute([$cnic]);

$admin=$stmt->fetch(PDO::FETCH_ASSOC);

if($admin && password_verify($password,$admin['password']))
{

$_SESSION['admin']=true;

$_SESSION['admin_id']=$admin['id'];

header("Location: ../dashboard.php");

exit();

}

else{

echo "<script>

alert('Invalid CNIC or Password');

window.location='../login.php';

</script>";

}

?>