<?php
use Admin\Lib\User;

include "inc/header.php";
include "inc/adminnav.php";
?>


<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid">
            <h1 class="mt-4">Users</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Users</li>
            </ol>
          
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" style="color: black;">
                    
                     <thead>
                        <tr>
                            <th>Firstname</th>
                            <th>Lastname</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Edit</th>
                            <th>Delete</th>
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
                                echo "<td><a href='users-edit.php?id=" . $user->id . "' class='btn btn-primary'>Edit</a></td>";
                                echo "<td><a href='users-delete.php?id=" . $user->id . "' class='btn btn-danger'>Delete</a></td>";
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