<?php 

namespace Admin\Lib;

use Exception;
use PDO;
use PDOException;

class Car extends Database
{
    use UploadPhoto;

    public $id;
    public $category_id;
    public $car_name;
    public $car_description;
    public $author;
    public $contact_phone;
    public $price_per_day;
    public $tags;
    public $published_date;
    public $km_limit_per_day;

    public $photo;
    public $photoImage;

    protected static $db_table = "cars";
    protected static $db_tables_fields = array('category_id', 
                                                'car_name', 
                                                'car_description', 
                                                'author', 
                                                'contact_phone', 
                                                'price_per_day',
                                                'tags',
                                                'published_date',
                                                'km_limit_per_day',
                                                'photo');
    
    public function getId(){
        return $this->id;
    }
    public function setId($id){
        $this->id=$id;
    }
    
    public function getCategory_id() {
    return $this->category_id;
    }
    public function setCategory_id($category_id) {
        $this->category_id = $category_id;
    }

    public function getCar_name() {
        return $this->car_name;
    }
    public function setCar_name($car_name) {
        $this->car_name = $car_name;
    }

    public function getCar_description() {
        return $this->car_description;
    }
    public function setCar_description($car_description) {
        $this->car_description = $car_description;
    }

    public function getAuthor() {
        return $this->author;
    }
    public function setAuthor($author) {
        $this->author = $author;
    }

    public function getContact_phone() {
        return $this->contact_phone;
    }
    public function setContact_phone($contact_phone) {
        $this->contact_phone = $contact_phone;
    }

    public function getPrice_per_day() {
        return $this->price_per_day;
    }
    public function setPrice_per_day($price_per_day) {
        $this->price_per_day = $price_per_day;
    }

    public function getTags() {
        return $this->tags;
    }
    public function setTags($tags) {
        $this->tags = $tags;
    }

    public function getPublishedDate() {
        return $this->published_date;
    }
    public function setPublishedDate($published_date) {
        $this->published_date = $published_date;
    }

    public function getKm_limit_per_day() {
        return $this->km_limit_per_day;
    }
    public function setKm_limit_per_day($km_limit_per_day) {
        $this->km_limit_per_day = $km_limit_per_day;
    }


    public function create()
    {
        try{
            $this->startupLoad($this->photoImage);
            $this->photo = $this->filename;
            $uploadFile = $this->uploadFile();
            if($uploadFile){
                if(parent::create()){
                    return true;
                }
            }else{
                foreach($this->errors as $error){
                    echo $error . "<br>";
                }
            }
        }catch(Exception $e){
            echo "User" . $e->getMessage();
        }
    }

    public function delete()
    {
        try{
            if(parent::delete()){

                $this->uploadfile = $this->src . $this->photo;
                
                if (!empty($this->photo) && file_exists($this->uploadfile)) {
                unlink($this->uploadfile);
                }

                return true;
            } else {
                return false;
            }
        }catch(Exception $e){
            echo "Post" . $e->getMessage();
        }
    }

    public function edit()
    {
        try {
            // Nëse useri ka ngarkuar foto të re
            if (!empty($this->photoImage['name'])) {
                // Fshi foton e vjetër nga serveri
                $oldPhotoPath = $this->src . $this->photo;
                if (file_exists($oldPhotoPath) && is_file($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }

                // Përgatit fotografinë e re
                $this->startupLoad($this->photoImage);
                $this->photo = $this->filename;
                $this->uploadFile();
            }

            $this->published_date = date('Y-m-d H:i:s');

            if(parent::update()){
                return true;
            }else{
                return false;
            }

        } catch (Exception $e) {
            echo "Post Edit Error: " . $e->getMessage();
            return false;
        }
    }


}

?>