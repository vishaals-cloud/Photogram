<?
include 'libs/load.php';
Session::start();
setcookie("name","vishaal",time()+3600,"/");
// print_r($_COOKIE);
// print_r($_SERVER);
print("\n<br>Session :<br>");
print_r($_SESSION);
if (isset($_GET['clear'])){
    print("Value Clearing....\n<br>");
    Session::unset();
}
if(Session::isset('a')){
    printf("<br>Value already exists.....Value: $_SESSION[a]\n");
}
else{
    Session::set('a',time());
    print("<br>Value set.....Value: $_SESSION[a]\n");
}
if(isset($_GET['destroy'])){
    Session::destroy();
    print("<br>Session Destroyed\n");
}
// print "Server :";
// print_r($_SERVER);
// print "GET :\n";
// print_r($_GET);
// print "POST :\n";
// print_r($_POST);
// print "FILES :\n";
// print_r($_FILES);
// print "COOkIES :\n";
// print_r($_COOKIE);
// print("_SESSION \n");
// print_r($_SESSION);
