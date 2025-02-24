<?

class User{
    public static function signup($name, $password, $email, $phone)
    {
        try{
        $conn=Database::getconnection();

        $sql = "INSERT INTO `Auth` (`Username`, `Password`, `email`, `ph.no`, `blocked`, `active`)
    VALUES ('$name', '$password', '$email', '$phone', '0', '1');";
    
        if ($conn->query($sql) === TRUE) {
            $result="Success";
            print($result);
        } else {
            throw new Exception("Error: " . $sql . "<br>" . $conn->error);
        }
        
        return $result;
}
catch(Exception $e){
    return $e->getMessage();
    }
}
}