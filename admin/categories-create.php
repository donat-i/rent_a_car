<?php
namespace Admin\Lib;

include "inc/header.php";
include "inc/adminnav.php";
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Categories</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Add Categories</li>
            </ol>
          
            <?php
                $category = new \Admin\Lib\Category();

                if(isset($_POST['submit']))
                {
                    $category->setName($_POST['name']);
                    $category->setDescription($_POST['description']);
                    
                    if($category->create()){
                        echo "<h4 style='color: green'>Category u krijua me sukses!</h4>";
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>
            
            <form method="post" class="form-group d-flex flex-column" style="width: 300px;">
                <label for="">Name</label>
                <input type="text" name="name" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Description</label>
                <input type="text" name="description" class="form-control mt-1" style="color: black;"> 
                <br>
                <input type="submit" name="submit" class="btn btn-success btn-icon-split" style="padding: 8px" value="Save">
            </form>

        </div>
    </main>
</div>
<?php 
include "inc/footer.php";