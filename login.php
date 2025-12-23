<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Diya Restaurants</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
        }
        .login-container {
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-image {
            background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
        }
        .login-form-section {
            padding: 10%;
        }
        .btn-warning {
            font-weight: 600;
            border-radius: 8px;
            padding: 12px;
        }
        .form-control {
            padding: 12px;
            border-radius: 8px;
        }
        .brand-logo {
            font-weight: 800;
            color: #ffc107;
            text-decoration: none;
            font-size: 1.5rem;
        }
        .social-btn {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            width: 100%;
            display: block;
            text-decoration: none;
            color: #333;
            margin-bottom: 10px;
            transition: 0.3s;
        }
        .social-btn:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<?php

    ob_start();
    session_start();

    $_SESSION['username'] = null;
    $_SESSION['contact'] = null;
    $_SESSION['address'] = null;
    $_SESSION['location'] = null;
    $_SESSION['role'] = null;

    include 'includes/database.php';
    include 'includes/Main.php';
    include 'includes/auth.php';

    if (isset($_POST['login'])) {
        
        $i_username = $_POST['username'];
        $i_password = $_POST['password'];


        if (mysqli_fetch_assoc(Main::Read("users WHERE username = '$i_username' AND password = '$i_password'")) > 0) {

            $s_username = mysqli_fetch_assoc(Main::Read("users WHERE username = '$i_username' AND password = '$i_password'"))['username'];
            $s_contact = mysqli_fetch_assoc(Main::Read("users WHERE username = '$i_username' AND password = '$i_password'"))['contact'];
            $s_address = mysqli_fetch_assoc(Main::Read("users WHERE username = '$i_username' AND password = '$i_password'"))['address'];
            $s_location = mysqli_fetch_assoc(Main::Read("users WHERE username = '$i_username' AND password = '$i_password'"))['location'];
            $s_role = mysqli_fetch_assoc(Main::Read("users WHERE username = '$i_username' AND password = '$i_password'"))['role'];

            $_SESSION['username'] = $s_username;
            $_SESSION['contact'] = $s_contact;
            $_SESSION['address'] = $s_address;
            $_SESSION['location'] = $s_location;
            $_SESSION['role'] = $s_role;

            if ($_SESSION['role'] == 'merchant') {
                header('location:Merchant/foods.php');
            } else {
                header('location:users/foods.php');
            }

        }
        
    }


?>

<div class="container-fluid">
    <div class="row login-container">
        
        <div class="col-lg-5 col-md-12 bg-white login-form-section">
            <div class="mb-5 text-center text-lg-start">
                <a href="#" class="brand-logo">DIVYA RESTAURANTS</a>
            </div>

            <h2 class="fw-bold mb-2">Welcome Back!</h2>
            <p class="text-muted mb-4">Please enter your details to start ordering.</p>

            <a href="users/foods.php" class="btn btn-outline-warning w-100 mb-4"> <i class="fa fa-compass" aria-hidden="true"></i> Explore</a>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="username">
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label">Password</label>
                    </div>
                    <input name="password" type="password" class="form-control" placeholder="••••••••">
                </div>
    
                <button name="login" type="submit" class="btn btn-warning w-100 mb-3">Sign In</button>
                
                <div class="text-center my-3">
                    <span class="text-muted small">OR</span>
                </div>

            </form>

            <p class="text-center mt-4 small">
                Don't have an account? <a href="register.php" class="text-warning fw-bold text-decoration-none">Sign Up</a>
            </p>
        </div>

        <div class="col-lg-7 d-none d-lg-block login-image">
            <div class="h-100 d-flex align-items-end p-5 text-white" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                <div>
                    <h1 class="display-4 fw-bold">The best meals <br> delivered to your door.</h1>
                    <p class="lead">Join over 10,000+ foodies in your city.</p>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>