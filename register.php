<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Diya Restaurants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
        }
        .register-container {
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-image {
            background-image: url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=1200&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
        }
        .form-section {
            padding: 8% 10%;
            overflow-y: auto;
            max-height: 100vh;
        }
        .btn-warning {
            font-weight: 600;
            border-radius: 8px;
            padding: 12px;
        }
        .form-control {
            padding: 10px;
            border-radius: 8px;
        }
        .brand-logo {
            font-weight: 800;
            color: #ffc107;
            text-decoration: none;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>


<?php

    ob_start();
    session_start();

    include 'includes/database.php';
    include 'includes/Main.php';
    include 'includes/auth.php';

    if (isset($_POST['signup'])) {

        $username = $_POST['username'];
        $contact = $_POST['contact'];
        $address = $_POST['address'];
        $location = $_POST['location'];
        $role = $_POST['role'];
        $password = $_POST['password'];
        
        Main::Create('users','username,contact,address,location,role,password',"'$username','$contact','$address','$location','$role','$password'");

        header('location:login.php');
    }

?>

<div class="container-fluid">
    <div class="row register-container">
        
        <div class="col-lg-7 d-none d-lg-block register-image">
            <div class="h-100 d-flex align-items-center p-5 text-white" style="background: rgba(0,0,0,0.3);">
                <div class="p-4">
                    <h1 class="display-3 fw-bold">Hungry?</h1>
                    <p class="lead">Create an account and get <b>20% OFF</b> your first order.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-5 col-md-12 bg-white form-section">
            <div class="mb-4 text-center text-lg-start">
                <a href="#" class="brand-logo">DIYA RESTAURANT</a>
            </div>

            <h2 class="fw-bold mb-2">Create Account</h2>
            <p class="text-muted mb-4">Join us and satisfy your cravings.</p>

            <form method="post">
                <div class="row">
                    
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input name="username" type="text" class="form-control" placeholder="Eg. username" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Phone Number</label>
                    <input name="contact" type="tel" class="form-control" placeholder="077 123 4567" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Address</label>
                    <input type="text" name="address" class="form-control" placeholder="205, Castle Street Colombo - 05" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Location</label>
                    <select name="location" id="" class="form-control mt-1" required>
                        <option value="Batticaloa">Batticaloa</option>
                        <option value="Ampara">Ampara</option>
                        <option value="Kalmunai">Kalmunai</option>
                        <option value="Nintavur">Nintavur</option>
                        <option value="Sammanturai">Sammanturai</option>
                        <option value="Pottuvil">Pottuvil</option>
                        <option value="Colombo">Colombo</option>
                        <option value="Negombo">Negombo</option>
                        <option value="Anuradhapura">Anuradhapura</option>
                        <option value="Jaffna">Jaffna</option>
                        <option value="Galle">Galle</option>
                        <option value="Kandy">Kandy</option>
                        <option value="Trincomalee">Trincomalee</option>
                        <option value="Matara">Matara</option>
                        <option value="Nuwara Eliya">Nuwara Eliya</option>
                        <option value="Ella">Ella</option>
                        <option value="Haputale">Haputale</option>
                        <option value="Dambulla">Dambulla</option>
                        <option value="Sigiriya">Sigiriya</option>
                        <option value="Mirissa">Mirissa</option>
                        <option value="Polonnaruwa">Polonnaruwa</option>
                        <option value="Weligama">Weligama</option>
                        <option value="Ratnapura">Ratnapura</option>
                        <option value="Kurunagale">Kurunagale</option>
                        <option value="Puttalam">Puttalam</option>
                        <option value="Mannar">Mannar</option>
                        <option value="Badulla">Badulla</option>
            </select>

                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Account Type</label>
                    <select name="role" id="" class="form-control">
                        <option value="user">User</option>
                        <option value="merchant">Merchant</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input name="password" type="password" class="form-control" placeholder="Min. 8 characters" required>
                </div>

                <button name="signup" type="submit" class="btn btn-warning w-100 mb-3">Sign Up</button>
            </form>

            <p class="text-center mt-3 small">
                Already have an account? <a href="login.php" class="text-warning fw-bold text-decoration-none">Login here</a>
            </p>
        </div>

    </div>
</div>

</body>
</html>