<?php 

namespace Admin\Lib;

class Category extends Database
{
    public $id;
    public $name;
    public $description;
    public $created_at;
    public $updated_at;

    protected static $db_table = "categories";
    protected static $db_tables_fields = array('name', 'description');

    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id=$id;
    }

    public function getName()
    {
        return $this->name;
    }
    public function setName($name)
    {
        $this->name=$name;
    }

    public function getDescription()
    {
        return $this->description;
    }
    public function setDescription($description)
    {
        $this->description=$description;
    }

}