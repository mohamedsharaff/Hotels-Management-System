<!doctype html>
<html lang="en">
  <head>
    <title>Diya Restaurant</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="../css/foods.css">

    <!-- Bootstrap CSS -->
    
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>

  <body>

  <?php include '../includes/init.php'; ?>

  <?php
  
    if (isset($_POST['btn-search'])) {
        
        $i_search = $_POST['i_search'];
        $i_location = $_POST['i_location'];

        header("location:foods.php?search=$i_search&location=$i_location");

    }

    if (isset($_GET['addToCart'])) {

            if ($_SESSION['username'] == null || $_SESSION['username'] == "") {

                header("location:../login.php");

            } else {

                $food_id = $_GET['addToCart'];
                $restaurant = Main::ReadByID('foods',$food_id)['restaurant'];

                Main::Create('cart',' food_id , username , contact , address , restaurant , status',"'$food_id','$username', '$contact', '$address', '$restaurant' , 'ordered' ");
                header("location:foods.php");
            }
        
        }
        

    if ($username !== null) {
        
        if (isset($_GET['checkout'])) {
            
            foreach (Main::Read("cart WHERE username = '$username'") as $cart) {

                $id = $cart['id'];

                $food_id = Main::ReadByID('cart',$id)['food_id'];
                $restaurant = Main::ReadByID('cart',$id)['restaurant'];
                $price = Main::ReadByID('foods',$food_id)['price'];
                
                Main::Create('orders',"food_id,username,contact,address,restaurant,price,o_status","'$food_id','$username','$contact','$address','$restaurant','$price','ordered'");

                Main::RemoveById('cart',$id);

                header('location:foods.php');
                
            }

        }

        if (isset($_GET['clearCart'])) {
            
            mysqli_query($conn,"DELETE FROM cart WHERE username = '$username' ");
            header('location:foods.php');

        }

        
        
    }

    
  
   ?>

<div class="container">


    <div class="row">
        
        <aside class="col-lg-2 d-none d-lg-block">
            <div class="sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-3">Categories</h5>
                <nav class="nav flex-column text-decoration-none">
                    <a class="category-link text-decoration-none" href="?search=popular&location=">Popular</a>
                    <a class="category-link text-decoration-none" href="?search=burger&location=">Burgers</a>
                    <a class="category-link text-decoration-none" href="?search=rice&location=">Rice</a>
                    <a class="category-link text-decoration-none" href="?search=kottu&location=">Kottu</a>
                    <a class="category-link text-decoration-none" href="?search=sides&location=">Sides</a>
                    <a class="category-link text-decoration-none" href="?search=drink&location=">Drinks</a>
                </nav>
            </div>
        </aside>

        <main class="col-lg-7 col-md-8">
            <section id="popular" class="mb-5">

            <!-- search  -->
            <form action="" method="post" class="">
                
            <input name="i_search" type="search" class="form-control" placeholder="Search foods here...">

            <!-- location  -->
            <select name="i_location" id="" class="form-control mt-1">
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
            
            <button name="btn-search" type="submit" class="btn btn-dark mt-1"><i class="fa fa-search" aria-hidden="true"></i> Search</button>
        
        </form>

                <!-- food card  -->
                <h3 class="fw-bold mb-4 mt-4">Most Popular</h3>
                <div class="row g-4">
                    

                    <?php

                    if (isset($_GET['search'])) {

                        $search = $_GET['search'];
                        $location = $_GET['location'];

                        $foods = Main::read("foods WHERE (food LIKE '%$search%' AND location = '$location') OR (location = '$location' AND details LIKE '%$search%') OR (location = '$location' AND price LIKE '%$search%') OR (location = '$location' AND restaurant LIKE '%$search%') ORDER BY id DESC ");

                    }else{
                        $foods = Main::read('foods ORDER BY id DESC');
                    }
                    
                    
                    foreach ( $foods as $food) : ?>
                       
                    <div class="col-md-6">

                    <div class="card food-card mt-2">
                            <img src="../images/<?php echo $food['image'] ?>" class="card-img-top" alt="Burger">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h5 class="card-title fw-bold"><?php echo $food['food'] ?></h5>
                                    <span class="text-success fw-bold"><?php echo $food['price'] ?> LKR</span>
                                </div>
                                <p class="card-text text-muted small m-0"><?php echo $food['details'] ?></p>
                                <p class="card-text text-danger small m-0"> <i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $food['location'] ?></p>
                                <p class="card-text text-primary small m-0 mb-1"><?php echo $food['restaurant'] ?></p>
                                <a href="?addToCart=<?php echo $food['id'] ?>" class="btn btn-warning w-100 btn-add"> <i class="fa fa-plus-circle mr-2" aria-hidden="true"></i> Add to Cart </a>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; //if ($foods > 0) { echo 'NO FOODS AVAILABLE IN THIS AREA'; };   ?>

                </div>
            </section>
        </main>




        <aside class="col-lg-3 col-md-4">
            <div class="cart-container shadow-sm">
                <h5 class="fw-bold border-bottom pb-2">Your Order</h5>
                <div class="cart-items my-3">

                <?php $total = 0 ; foreach (Main::read("cart WHERE username = '$username'") as $cart) : ?>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="small"><?php echo Main::ReadByID('foods',$cart['food_id'])['food']; ?></span>
                        <span class="small fw-bold"><?php echo Main::ReadByID('foods',$cart['food_id'])['price']; ?> LKR</span>
                    </div>

                    <?php $total = $total + Main::ReadByID('foods',$cart['food_id'])['price']; ?>

                <?php endforeach; ?>
                    <p class="text-muted text-center py-3 small">Add more items to your meal!</p>
                </div>
                <div class="border-top pt-2">
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span><?php echo $total; ?> LKR</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold text-danger">
                        <span>Delivery</span>
                        <span><?php $delivery_fees = 300; echo $delivery_fees; ?> LKR </span>
                    </div>
                    <hr>
                    <a href="?checkout" class="btn btn-dark w-100 py-2 fw-bold">Confirm <?php echo $total + $delivery_fees; ?> LKR</a>
                    <a href="?clearCart" class="btn btn-outline-dark w-100 py-2 fw-bold mt-2">Clear</a>

                </div>
            </div>
        </aside>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>