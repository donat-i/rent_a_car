<?php
namespace Admin\Lib;

use Admin\Lib\Car;

include "inc/header.php";
include "inc/adminnav.php";

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Cars</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Delete Cars</li>
            </ol>
          
            <?php
                $car = new car();
                $car_data = $car->find_id($_GET['id']);

                if(!$car_data){
                    echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    exit();
                }

                if(isset($_POST['submit']))
                {
                    
                    if($car_data->delete()){
                        echo "<h4 style='color: green'>Car u fshi me sukses</h4>";
                        // header("Location: cars.php");
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>

            <form method="post" enctype="multipart/form-data" class="form-group d-flex flex-column" style="width: 300px;">
                <label for="">Id</label>
                <input type="text" name="id" readonly value="<?php echo $car_data->id?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Category</label>
                <input type="text" name="category_id" readonly value="<?php echo $car_data->category_id?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Car Name</label>
                <input type="text" name="car_name" readonly value="<?php echo $car_data->car_name?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Car Description</label>
                <input type="text" name="car_description" readonly value="<?php echo $car_data->car_description?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Author</label>
                <input type="text" name="author" readonly value="<?php echo $car_data->author?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Phone</label>
                <input type="text" name="contact_phone" readonly value="<?php echo $car_data->contact_phone?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Price per Day</label>
                <input type="text" name="price_per_day" readonly value="<?php echo $car_data->price_per_day?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Tags</label>
                <input type="text" name="tags" readonly value="<?php echo $car_data->tags?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Kilometers per Day</label>
                <input type="text" name="km_limit_per_day" readonly value="<?php echo $car_data->km_limit_per_day ?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <input type="submit" name="submit" class="btn btn-danger btn-icon-split" style="padding: 8px" value="Delete">
            </form>

        </div>
    </main>
</div>
<?php 
include "inc/footer.php";