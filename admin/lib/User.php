<?php 

namespace Admin\Lib;

use Exception;
use PDO;
use PDOException;

class User extends Database
{
    use UploadPhoto;
    public $id;
    public $firstname;
    public $lastname;
    public $phone;
    public $email;
    public $password;
    public $role;
    
    protected static $db_table = "users";
    protected static $db_tables_fields = array('firstname', 'lastname', 'phone', 'email', 'password', 'role');
    
    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id=$id;
    }
    
    public function getFirstname()
    {
        return $this->firstname;
    }
    public function setFirstname($firstname)
    {
        $this->firstname=$firstname;
    }
    
    public function getLastname()
    {
        return $this->lastname;
    }
    public function setLastname($lastname)
    {
        $this->lastname=$lastname;
    }
    
    public function getPhone()
    {
        return $this->phone;
    }
    public function setPhone($phone)
    {
        $this->phone=$phone;
    }

    public function getEmail()
    {
        return $this->email;
    }
    public function setEmail($email)
    {
        $this->email=$email;
    }

    public function getPassword()
    {
        return $this->password;
    }
    public function setPassword($password)
    {
        $this->password=$password;
    }

    public function getRole()
    {
        return $this->role;
    }
    public function setRole($role)
    {
        $this->role=$role;
    }

    public function verifyUser()
    {
        $sql = "SELECT * FROM users WHERE email=:email AND password=:password";
        $stmt = $this->prepare($sql);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, __NAMESPACE__ . "\\{$this->getClassName()}");
        return $stmt->fetch();
    }

}

?>