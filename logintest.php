<?php
include "libs/load.php"; 
$username="Vishaalsingaravel@gmail.com";
$password=isset($_GET['password'])?$_GET['password']:"";
$result=null;
if(isset($_GET['logout'])){
    Session::destroy();
    print("Session Destroyed , Please log in again <a href='logintest.php'>Login</a>");
}
else{
if(Session::get(('is_logged_in'))){
    $userdata=Session::get('session_user');
    print("Welcome Back , $userdata[Username]");
    $result=$userdata;
}else{
    print("No Session found, please log in");
    $result=user::login($username,$password);



if($result){
    echo "<br>Login Successfull , $result[Username] ";
    Session::set('is_logged_in',true);
    Session::set('session_user',$result);
}
else{
    echo 'Login Failed',$username;
}
}
echo <<<Eol
<br><a href="logintest.php?logout">Logout</a>
Eol;
}