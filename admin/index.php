<?php

use Admin\Lib\User;
use Admin\Lib\Category;
use Admin\Lib\Car;

include "inc/header.php";
include "inc/adminnav.php";
?>
    

<!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Dashboard</h1>
                    

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Users: </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="color: black;">
                                    <thead>
                                        <tr>
                                            <th>Firstname</th>
                                            <th>Lastname</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $user = new User();
                                            $users = $user->find_all();
                                            foreach($users as $user) {
                                                echo "<tr>";
                                                echo "<td>" . $user->firstname . "</td>";
                                                echo "<td>" . $user->lastname . "</td>";
                                                echo "<td>" . $user->phone . "</td>";
                                                echo "<td>" . $user->email . "</td>";
                                                echo "<td>" . $user->role . "</td>";
                                                echo "<tr>";
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Firstname</th>
                                            <th>Lastname</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Categories: </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="color: black;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Description</th>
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
                                                echo "<tr>";
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Cars: </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="color: black;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Category ID</th>
                                            <th>Car Name</th>
                                            <th>Car Description</th>
                                            <th>Author</th>
                                            <th>Phone</th>
                                            <th>Price per day</th>
                                            <th>Tags</th>
                                            <th>Published Date</th>
                                            <th>Km Limit per Day</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $car = new Car();
                                            $cars = $car->find_all();
                                            foreach($cars as $car) {
                                                echo "<tr>";
                                                echo "<td>" . $car->id . "</td>";
                                                echo "<td>" . $car->category_id . "</td>";
                                                echo "<td>" . $car->car_name . "</td>";
                                                echo "<td>" . $car->car_description . "</td>";
                                                echo "<td>" . $car->author . "</td>";
                                                echo "<td>" . $car->contact_phone . "</td>";
                                                echo "<td>" . $car->price_per_day . "</td>";
                                                echo "<td>" . $car->tags . "</td>";
                                                echo "<td>" . $car->published_date . "</td>";
                                                echo "<td>" . ($car->km_limit_per_day === NULL ? 'Unlimited' : $car->km_limit_per_day) . "</td>";
                                                echo "<tr>";
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>ID</th>
                                            <th>Category ID</th>
                                            <th>Car Name</th>
                                            <th>Car Description</th>
                                            <th>Author</th>
                                            <th>Phone</th>
                                            <th>Price per day</th>
                                            <th>Tags</th>
                                            <th>Published Date</th>
                                            <th>Km Limit per Day</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

           
            <!-- End of Main Content -->
<?php 
include "inc/footer.php" 
?>