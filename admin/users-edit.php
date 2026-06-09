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
                <li class="breadcrumb-item active">Edit Users</li>
            </ol>
          
            <?php
                $user = new User();
                $user_data = $user->find_id($_GET['id']);

                if(isset($_POST['submit']))
                {
                    $user_data->setFirstname($_POST['firstname']);
                    $user_data->setLastname($_POST['lastname']);
                    $user_data->setPhone($_POST['phone']);
                    $user_data->setEmail($_POST['email']);
                    $user_data->setRole($_POST['role']);

                    if($user_data->update()){
                        echo "<h4 style='color: green'>Update me sukses!</h4>";
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>
            
            <form method="post" class="form-group d-flex flex-column" style="width: 300px;">
                <label for="">First Name</label>
                <input type="text" name="firstname" value="<?php echo $user_data->firstname?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Last Name</label>
                <input type="text" name="lastname" value="<?php echo $user_data->lastname?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Phone</label>
                <input type="text" name="phone" value="<?php echo $user_data->phone?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Email</label>
                <input type="text" name="email" value="<?php echo $user_data->email?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Password</label>
                <input type="text" name="password" value="<?php echo $user_data->password?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Role</label>
                <select name="role" id="role" class="form-control mt-1" style="color: black;">
                    <option value="admin" <?php echo ($user_data->role === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="user" <?php echo ($user_data->role === 'user') ? 'selected' : ''; ?>>User</option>
                </select>
                <br>
                <input  type="submit" name="submit" class="btn btn-success btn-icon-split" style="padding: 8px" value="Update">
            </form>

        </div>
    </main>
</div>

<?php 
include "inc/footer.php";