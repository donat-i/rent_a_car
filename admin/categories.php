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
                <li class="breadcrumb-item active">Categories</li>
            </ol>
          
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="color: black;">
                    
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                            
                            $category = new Category();
                            $categories = $category->find_all();
                            foreach($categories as $category) {
                                echo "<tr>";
                                echo "<td>" . $category->id . "</td>"; 
                                echo "<td>" . $category->name . "</td>"; 
                                echo "<td>" . $category->description . "</td>";
                                echo "<td><a href='categories-edit.php?id=" . $category->id . "' class='btn btn-primary'>Edit</a></td>";
                                echo "<td><a href='categories-delete.php?id=" . $category->id . "' class='btn btn-danger'>Delete</a></td>";
                                echo "<tr>";
                            }
                        ?>
                    </tbody>
                    
                    <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </tfoot>
                    
                </table>
            </div>
        </div>
    </main>
</div>

<?php 
include "inc/footer.php";