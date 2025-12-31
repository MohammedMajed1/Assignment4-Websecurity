<?php
session_start();

if(!isset($_SESSION['role'])){
    die("يجب تسجيل الدخول");
}

$usertype = $_SESSION['role'];
$requestedType = $_GET['type'] ?? 'user';

if($requestedType === 'admin' && $usertype !== 'admin'){
    die("ليس لديك صلاحية الوصول ");
}
 
if($requestedType === 'admin'){
    echo "<h2>Admin Page</h2>";

}else{
    echo "<h2>User Page</h2>";
}
?>
