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
                <li class="breadcrumb-item active">Delete Users</li>
            </ol>
          
            <?php
                $user = new User();
                $user_data = $user->find_id($_GET['id']);

                if(!$user_data)
                {
                    echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    exit();
                }

                if(isset($_POST['submit']))
                {
                    if($user_data->delete())
                    {
                        echo "<h4 style='color: green'>User u fshi me sukses!</h4>";
                    }else{
                        echo "<h4 style='color: red'>Dicka shkoi keq</h4>";
                    }
                }
            ?>
            
            <form method="post" class="form-group d-flex flex-column" style="width: 300px;">
                <label for="">First Name</label>
                <input type="text" name="firstname" readonly value="<?php echo $user_data->firstname?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Last Name</label>
                <input type="text" name="lastname" readonly value="<?php echo $user_data->lastname?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Phone</label>
                <input type="text" name="phone" readonly value="<?php echo $user_data->phone?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Email</label>
                <input type="text" name="email" readonly value="<?php echo $user_data->email?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Password</label>
                <input type="text" name="password" readonly value="<?php echo $user_data->password?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <label for="">Role</label>
                <input type="text" name="password" readonly value="<?php echo $user_data->role?>" class="form-control mt-1" style="color: black;"> 
                <br>
                <input type="submit" name="submit" class="btn btn-danger btn-icon-split" style="padding: 8px" value="Delete" >
            </form>

        </div>
    </main>
</div>
<?php 
include "inc/footer.php";