<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="admin/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .bg-gradient-primary-login {
            background-color: #4e73df;
            background-image: linear-gradient( 180deg, #000000ff 1%, #224abe 100%);
            background-size: cover
        }
    </style>
</head>

<body class="bg-gradient-primary-login">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #112768ff;">
        <div class="container">
            <a class="navbar-brand" href="index.php">D - Rent a Car</a>
            <a class="nav-link active" href="index.php" style="color: #fff;">Home</a></li>
         </div>
    </nav>
       
    <div class="container">  
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">Login</h3>
                            </div>
                            <div class="card-body">
                                <?php
                                    include "admin/autoloader.php";
                                    $session = new \Admin\Lib\Session();
                                    if($session->isSignedIn())
                                    {
                                        header("Location: admin/index.php");
                                    }
                                    
                                    if(isset($_POST['login']))
                                    {   
                                        $user = new \Admin\Lib\User();
                                        $user->setEmail($_POST['email']);
                                        $user->setPassword($_POST['password']);
                                        $user->verifyUser();
                                        $user = $user->verifyUser();
                                        if($user){
                                            $session->login($user);
                                            header("Location: admin/index.php");
                                        }else{
                                            $session->message("Your email or password is incorrect");
                                        }
                                    }
                                    $message = $session->message();
                                    if($message){
                                        echo '<div class="alert alert-danger">' . $message . '</div>';
                                    }
                                ?>
                                <form method="post">
                                    <div class="form-group">
                                        <label class="small mb-1" for="inputEmailAddress">Email</label>
                                        <input class="form-control py-4" value="" name="email" id="inputEmailAddress" type="email" placeholder="Enter email address" />
                                    </div>
                                    <div class="form-group">
                                        <label class="small mb-1" for="inputPassword">Password</label>
                                        <input class="form-control py-4" value="" name="password" id="inputPassword" type="password" placeholder="Enter password" />
                                    </div>
                                    <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <input type="submit" name="login" value="Login" class="btn btn-primary">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>