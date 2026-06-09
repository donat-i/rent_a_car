<?php
use Admin\Lib\Category;

include "inc/header.php";
include "inc/adminnav.php";

?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Categories</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Edit Categories</li>
            </ol>
          
            <?php
                $category = new Category();
                $category_data = $category->find_id($_GET['id']);

                if(isset($_POST['submit']))
                {
                    $category_data->setName($_POST['name']);
                    $category_data->setDescription($_POST['description']);
                    if($category_data->update()){
                        echo "<h4 style='color: green'>Category u ndyshua me sukses!</h4>";
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>
            
            <form method="post" class="form-group d-flex flex-column" style="width: 300px;">
                <label for="">ID</label>
                <input type="text" name="id" readonly value="<?php echo $category_data->id?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Name</label>
                <input type="text" name="name" value="<?php echo $category_data->name?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Description</label>
                <input type="text" name="description" value="<?php echo $category_data->description?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <input type="submit" name="submit" class="btn btn-success btn-icon-split" style="padding: 8px" value="Update">
            </form>

        </div>
    </main>
</div>

<?php 
include "inc/footer.php";