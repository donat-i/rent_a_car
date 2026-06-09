<?php
use Admin\Lib\Car;
use Admin\Lib\Category;

include "inc/header.php";
include "inc/adminnav.php";

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Cars</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Edit Cars</li>
            </ol>
          
            <?php
                $car = new car();
                $car_data = $car->find_id($_GET['id']);

                if(isset($_POST['submit']))
                {
                    $car_data->setId($_POST['id']);
                    $car_data->setCategory_id($_POST['category_id']);
                    $car_data->setCar_name($_POST['car_name']);
                    $car_data->setCar_description($_POST['car_description']);
                    $car_data->setAuthor($_POST['author']);
                    $car_data->setContact_phone($_POST['contact_phone']);
                    $car_data->setPrice_per_day($_POST['price_per_day']);
                    $car_data->setTags($_POST['tags']);
                    $car_data->setPublishedDate(date('Y-m-d H:i:s'));
                    
                    $km = trim($_POST['km_limit_per_day']);
                    $car_data->setKm_limit_per_day($km === "" ? NULL : (int)$km);

                    $car_data->photoImage = $_FILES['car-photo'];

                    if($car_data->edit())
                    {
                        echo "<h4 style='color: green'>Update me sukses!</h4>";
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>
            
            <form method="post" enctype="multipart/form-data" class="form-group d-flex flex-column" style="width: 300px;">
                <label for="">Photo</label>
                <input type="file" name="car-photo"> 
                <br>
                <label for="">Id</label>
                <input type="text" name="id" readonly value="<?php echo $car_data->id?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Category</label>
                <select name="category_id" class="form-control mt-1" style="color: black;">
                    <?php 
                    $category = new Category();
                    $categories = $category->find_all();
                    foreach($categories as $category): ?>
                        <option value="<?php echo $category->id ?> " 
                            <?php if($car_data->category_id == $category->id) echo 'selected'; ?>>
                            <?php echo $category->name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <br>
                <label for="">Car Name</label>
                <input type="text" name="car_name" value="<?php echo $car_data->car_name?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Car Description</label>
                <input type="text" name="car_description" value="<?php echo $car_data->car_description?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Author</label>
                <input type="text" name="author" value="<?php echo $car_data->author?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Phone</label>
                <input type="text" name="contact_phone" value="<?php echo $car_data->contact_phone?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Price per Day</label>
                <input type="text" name="price_per_day" value="<?php echo $car_data->price_per_day?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Tags</label>
                <input type="text" name="tags" value="<?php echo $car_data->tags?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Kilometers per Day</label>
                <h6 style="color: #8c8f9b">Nese nuk ka limit per kilometra mos e ploteso, shfaqet: UNLIMITED!</h6>
                <input type="text" name="km_limit_per_day" value="<?php echo $car_data->km_limit_per_day ?? ''  ?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <input type="submit" name="submit" class="btn btn-success btn-icon-split" style="padding: 8px" value="Update">
            </form>

        </div>
    </main>
</div>
<?php 
include "inc/footer.php";