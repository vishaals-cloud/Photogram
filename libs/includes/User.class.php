<?

class User{
    public static function signup($name, $password, $email, $phone)
    {
        try{
            $options = [
                // Increase the bcrypt cost from 12 to 13.
                'cost' => 10,
            ];
            $password= password_hash($password,PASSWORD_BCRYPT,$options);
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
public  static function login($user,$pass) {
    $query= "SELECT `Username`, `Password`, `id` FROM `Auth` WHERE `email` = '$user'";
    $conn=Database::getconnection();
    $result = $conn->query($query);
    if ($result->num_rows ==1){
        $row=$result->fetch_assoc();
        if (password_verify($pass, $row['Password'])) {
            // Password is correct
            return $row;
        }
    
    else{
        return false;
    }
 }
    else{
        return false;
    }
}
}