<?php

namespace Admin\Lib;

use PDO;
use PDOException;
use ReflectionClass;
use Throwable;

abstract class Database
{
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $dbname = 'rent_a_car';

    public function __construct()
    {
        $this->connectDB();
    }

    private function connectDB()
    {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->dbname;


            $pdo = new PDO($dsn, $this->user, $this->pass);


            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (Throwable $e) {
            echo "Lidhja me bazen e shenimeve deshtoi " . $e->getMessage();
        }
    }

    public function prepare($sql)
    {
        return $this->connectDB()->prepare($sql);
    }

    public function getClassName()
    {
        $class_name = new ReflectionClass($this);
        return ucfirst($class_name->getShortName());
    }

    protected function properties()
    {
        $properties = [];
        foreach (static::$db_tables_fields as $db_field){
            if(property_exists($this, $db_field)){
                $properties[$db_field] = $this->$db_field;
            }
        }
        return $properties;
    }

    public function find_all()
    {
        $sql = "SELECT * FROM " . static::$db_table;
        $stmt = $this->prepare($sql);
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, __NAMESPACE__ . "\\{$this->getClassName()}"); 
        return $stmt->fetchAll();
        
    }

    public function find_id($id)
    {
        $this->id = $id;
        $sql = "SELECT * FROM " . static::$db_table;
        $sql .= " WHERE id=:id"; 
        $stmt = $this->prepare($sql); 
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT); 
        $stmt->execute(); 
        $stmt->setFetchMode(PDO::FETCH_CLASS, __NAMESPACE__ . "\\{$this->getClassName()}"); 
        return $stmt->fetch();
    }

    public function create(){
        try{
            $properties = $this->properties();
            
            $sql = "INSERT INTO " . static::$db_table . "(" . implode(",", array_keys($properties)) . ")";
            $sql .= "VALUES ('" . implode("','", array_values($properties)) . "')";
        
            $stmt = $this->prepare($sql);
            $stmt-> execute();
            return true;
        }catch (PDOException $e){
            die("Error during the registration process!" . $e->getMessage());
        }
    }

    public function update()
    {
        try{
            $properties = $this->properties();
            $properties_pair = [];
            
            foreach($properties as $key => $value) {
                if ($value === null) {
                    $properties_pair[] = "$key=NULL";
                } else {
                    $properties_pair[] = "$key='$value'";
                }
            }

            $sql = "UPDATE ". static::$db_table . " SET " ;
            $sql .= implode(", ", $properties_pair);
            $sql .= " WHERE id=:id";
            
            $stmt = $this->prepare($sql);
            $stmt->bindParam(':id', $this->id);
            $stmt->execute();
            return true;
        } catch (PDOException $e){
            die("Error during the registration process!" . $e->getMessage());
            return false;
        }
    }

    public function delete()
    {
        try{
            $sql = "DELETE FROM " . static::$db_table . " WHERE id=:id";
            $stmt = $this->prepare($sql);
            $stmt->bindParam(':id', $this->id);
            $stmt->execute();
            return true;
        } catch(PDOException $e){
            echo $e->getMessage();
            return false;
        }
    }

}
?>    