<pre>
    
    <?php
     include 'libs/load.php';
    // if(signup("Vishaal","vishaal@123?","vishaal@gmail.com","1234567890")){
    //     print"Success";
    // }
    // else{
    //     print"Failed";
    // } 
    
    // print"Server :";
    // print_r($_SERVER);
    // print"GET :\n";
    // print_r($_GET);
    // print"POST :\n";
    // print_r($_POST);
    // print"FILES :\n";
    // print_r($_FILES);
    // print"COOkIES :\n";
    // print_r($_COOKIE);
    $mic1 = new Mic("Sony");
    print("Brand :".$mic1->get_brand());
    $mic1->set_color("Black");
    print("\nColor :".$mic1->get_color()."\n");
    $conn=Database::getconnection();
    $conn=Database::getconnection();
    print_r("Connection :".$conn);
    ?>
</pre>
