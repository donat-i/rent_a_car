<?php
use Admin\Lib\Car;
use Admin\Lib\Category;
use Admin\Lib\User;

include "inc/header.php";
include "inc/adminnav.php";

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Cars</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Add Cars</li>
            </ol>
        
            <?php
                $car = new Car();

                if(isset($_POST['submit']))
                {
                    $car->setCategory_id($_POST['category_id']);
                    $car->setCar_name($_POST['car_name']);
                    $car->setCar_description($_POST['car_description']);
                    $car->setAuthor(1);
                    $car->setContact_phone($_POST['contact_phone']);
                    $car->setPrice_per_day($_POST['price_per_day']);
                    $car->setTags($_POST['tags']);
                    $car->setPublishedDate(date('Y-m-d H:i:s'));
                    
                    $car->setKm_limit_per_day(!empty($_POST['km_limit_per_day']) ? $_POST['km_limit_per_day'] : 'Unlimited');

                    $car->photoImage = $_FILES['car-photo'];

                    if($car->create()){
                        echo "<h4 style='color: green'>Car u kriju me sukses!</h4>";
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>
        
            <form method="post" enctype="multipart/form-data" class="form-group d-flex flex-column" style="width: 300px;">
                <label for="">Photo</label>
                <input type="file" name="car-photo"> 
                <br>
                <label for="">Category</label>
                <select name="category_id" class="form-control mt-1" style="color: black;">
                     <?php 
                        $category = new Category();
                        $categories = $category->find_all();
                        foreach($categories as $category): ?>
                            <option value="<?php echo $category->id ?>">
                                <?php echo $category->name ?>
                            </option>
                    <?php endforeach; ?>
                </select>
                <br>
                <label for="">Car Name</label>
                <input type="text" name="car_name"  class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Car Description</label>
                <input type="text" name="car_description" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Author</label>
                <select name="author" class="form-control mt-1" style="color: black;">
                    <?php 
                    $users = (new User())->find_all();
                    foreach($users as $user): ?>
                        <option value="<?php echo $user->id ?>">
                            <?php echo $user->firstname . " " . $user->lastname; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <br>
                <label for="">Phone</label>
                <input type="text" name="contact_phone" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Price per Day</label>
                <input type="text" name="price_per_day" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Tags</label>
                <input type="text" name="tags"  class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Kilometers per Day</label>
                <h6 style="color: #8c8f9b">Nese nuk ka limit per kilometra mos e ploteso, shfaqet: UNLIMITED!</h6>
                <input type="text" name="km_limit_per_day" class="form-control mt-1" style="color: black;"> 
                <br>
                <input type="submit" name="submit" class="btn btn-success btn-icon-split" style="padding: 8px" value="Save">
            </form>

        </div>
    </main>


<?php 
include "inc/footer.php";