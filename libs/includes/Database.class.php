<?
class Database
{
    public static $conn = null;
    public static function getconnection()
    {
        if (Database::$conn == null) {
            $servername = "mysql.selfmade.ninja:3306";
            $dbusername = "Vishaal_2006";
            $dbpassword = "Vishaal_2006";
            $dbname = "Vishaal_2006_learn_php";

            // Create connection

            $connection = new mysqli($servername, $dbusername, $dbpassword, $dbname);
            // Check connection
            if ($connection->connect_error) {
                die("Connection failed: " . $connection->connect_error);
            } else {
                print("Connected successfully\n");
                Database::$conn = $connection;
                return Database::$conn;
            }
        } else {
            print("Connection already exists\n");
            return Database::$conn;
        }
    }
}
