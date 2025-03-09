<?php
include_once "includes/Session.class.php";
include_once "includes/Mic.class.php";
include_once "includes/User.class.php";
include_once "includes/Database.class.php";

Session::start();

function load_template($name)
{
    include "_templates/$name.php";
}
function verification($username, $password)
{
    if ($username == "vishaalsingaravel@gmail.com" && $password == "vishaal@123?") {
        return true;
    } else {
        return false;
    }
// }
// function signup($username, $password, $email, $phone)
// {
//    $conn=Database::getconnection();

//     $sql = "INSERT INTO `Auth` (`Username`, `Password`, `email`, `ph.no`, `blocked`, `active`)
// VALUES ('$username', '$password', '$email', '$phone', '0', '1');";

//     if ($conn->query($sql) === TRUE) {
//         $result="Success";
//     } else {
//         throw new Exception("Error: " . $sql . "<br>" . $conn->error);
//     }

//     $conn->close();
//     return $result;
// }



}