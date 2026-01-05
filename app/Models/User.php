<?php
require dirname(__DIR__) . '/Config/Database.php';
class User extends Database
{
    private $tableName = "users";
    public $name;
    public $email;
    public $password;

    public function register($name, $email, $password)
    {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;

        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        $query = "INSERT INTO {$this->tableName} (name,email,password) VALUES (:name,:email,:password)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
