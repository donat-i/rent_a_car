<?php
use Admin\Lib\Car;

include "inc/header.php";
include "inc/adminnav.php";
?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Cars</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Cars</li>
            </ol>
          
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="color: black;">
                    
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Category ID</th>
                            <th>Car Name</th>
                            <th>Car Description</th>
                            <th>Author</th>
                            <th>Phone</th>
                            <th>Price per Day</th>
                            <th>Tags</th>
                            <th>Published Date</th>
                            <th>Km Limit per Day</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                            
                            $car = new Car();
                            $cars = $car->find_all();
                            foreach($cars as $car) {
                                echo "<tr>";
                                echo "<td>" . $car->id . "</td>"; 
                                echo "<td><img src='uploads/" . $car->photo . "' alt='car_photo' width='80'></td>"; 
                                echo "<td>" . $car->category_id . "</td>"; 
                                echo "<td>" . $car->car_name . "</td>"; 
                                echo "<td>" . $car->car_description . "</td>"; 
                                echo "<td>" . $car->author . "</td>";
                                echo "<td>" . $car->contact_phone . "</td>";
                                echo "<td>" . $car->price_per_day . "</td>";
                                echo "<td>" . $car->tags . "</td>";
                                echo "<td>" . $car->published_date . "</td>";
                                echo "<td>" . ($car->km_limit_per_day === NULL ? 'Unlimited' : $car->km_limit_per_day) . "</td>";
                                echo "<td><a href='cars-edit.php?id=" . $car->id . "' class='btn btn-primary'>Edit</a></td>";
                                echo "<td><a href='cars-delete.php?id=" . $car->id . "' class='btn btn-danger'>Delete</a></td>";
                                echo "<tr>";
                            }
                        ?>
                    </tbody>
                    
                    <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Category ID</th>
                            <th>Car Name</th>
                            <th>Car Description</th>
                            <th>Author</th>
                            <th>Phone</th>
                            <th>Price per Day</th>
                            <th>Tags</th>
                            <th>Published Date</th>
                            <th>Km Limit per Day</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </tfoot>
                    
                </table>
            </div>
        </div>
    </main>


<?php 
include "inc/footer.php";