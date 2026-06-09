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
                <li class="breadcrumb-item active">Add Users</li>
            </ol>
          
            <?php
                $user = new User();

                if(isset($_POST['submit']))
                {   
                    $user->setFirstname($_POST['firstname']);
                    $user->setLastname($_POST['lastname']);
                    $user->setPhone($_POST['phone']);
                    $user->setEmail($_POST['email']);
                    $user->setPassword($_POST['password']);
                    $user->setRole($_POST['role']);
                
                    
                    if($user->create())
                    {
                        echo "<h4 style='color: green'>User u shtua me sukses!</h4>";
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>
            
            <form method="post" class="form-group d-flex flex-column" style="width: 300px;">
                
                <label for="">First Name</label>
                <input type="text" name="firstname" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Last Name</label>
                <input type="text" name="lastname" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Phone</label>
                <input type="text" name="phone" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Email</label>
                <input type="text" name="email" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Password</label>
                <input type="text" name="password" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Role</label>
                <select name="role" id="role" class="form-control mt-1" style="color: black;">
                    <option value="admin" <?php echo ($user->role === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="user" <?php echo ($user->role === 'user') ? 'selected' : ''; ?>>User</option>
                </select>
                <br>
                <input type="submit" name="submit" class="btn btn-success btn-icon-split" style="padding: 8px" value="Save">
            </form>

        </div>
    </main>
</div>
<?php 
include "inc/footer.php";